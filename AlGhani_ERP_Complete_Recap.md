# New Al-Ghani Traders ERP — Complete Project Recap

Audit note: This is a legacy/source recap document. Use it for business requirements, old Access/PyQt lessons, report ideas, and customer workflow details only. The current production implementation plan is the web ERP plan in `SKILL.md`, `ERP_MASTER_PLAN.md`, `DIRECTORY_STRUCTURE.md`, and `docs/01` through `docs/32`. Do not use the PyQt6, SQLite, or desktop-app architecture from this file unless the project owner explicitly changes the current Laravel/React/PostgreSQL/Redis plan.

## Everything discussed, every decision, every detail — in one document

**Business:** New Al-Ghani Traders
**Owner:** ReBirth
**Location:** Railway Road, Sadiqabad, Pakistan
**Phone:** 0305-2457950
**Business type:** Crop protection and fertilizer dealer
**Suppliers:** Sungro, Fertiscience, Five Brother Agro Services, FMC, Tara Group

---

## 1. PROJECT DECISIONS — ARCHITECTURE

| Decision | Detail |
|---|---|
| Platform | Python 3.14 + PyQt6 desktop app |
| Database | SQLAlchemy ORM + SQLite (WAL mode) |
| Theme | Light theme — forest green sidebar (#133215), olivine accents (#92B775), cream background (#F3E8D3), white cards |
| Icons | Custom SVG path-based icons via QSvgRenderer |
| Emojis | NONE anywhere in UI — all plain text labels |
| Numeric safety | All database Numeric fields wrapped with float() before arithmetic to avoid Decimal/float type errors |
| ORM safety | All queries return plain dicts (not ORM objects) to avoid DetachedInstanceError on lazy relationships |

---

## 2. BUSINESS RULES — EVERY DECISION

### 2.1 Accounts System

| Decision | Detail |
|---|---|
| Unified account list | Every party (customer, supplier, cash, bank, expense, committee, misc) in one "accounts" table |
| Account code | Auto-generated OR user-typed (both supported) |
| Account types | CUSTOMER, SUPPLIER, CASH, BANK, EXPENSE, COMMITTEE, MISCELLANEOUS, OTHER |
| Fields per account | Code, Name, Type, Mobile, Phone, Address, Area, City, Region, Opening Balance Dr/Cr, Notes |
| Khata field | Not used in database — just running balance display |
| Category | Uses Area/Region fields, not a separate category |
| Balance on sale | Yes — system shows customer balance when selected on sale bill |
| Old system had 392 accounts | Import available via one-click button in Settings |

### 2.2 Products and Stock

| Decision | Detail |
|---|---|
| Base unit | Smallest sellable unit (bottle, bag, litre, kg, piece etc.) |
| Carton/pack | Optional per product — set units per carton (e.g. 12 bottles per carton) |
| Two prices | Base unit price and carton price (can be same or different) |
| Stock tracking | Always in base units internally |
| Stock display | Both — "78 bottles (6 cartons + 6 loose)" |
| Selling | Choose per invoice line: sell by UNIT or by CARTON |
| Customer invoice shows | Both: "2 cartons (24 bottles)" or "6 bottles" |
| Receiving stock | Enter cartons received, base units calculated automatically. Or type units directly. Both fields visible, either editable |
| Pack size | Set when adding product. Most products (~75%) have carton concept |
| Price fields | MRP (printed price), FRP (field/farmer rate), Sale Rate, Purchase Rate, Average Rate |
| Commission | Per-product commission percentage from supplier (visible on purchase form) |
| Reorder level | Set per product — triggers low stock alert |
| Expiry tracking | Optional per product — date tracked per batch |
| Shelf life days | Default 730 days (2 years) for pesticides |
| Expiry alert | Warn X days before expiry (default 90 days) |

### 2.3 Batch Tracking

| Decision | Detail |
|---|---|
| Batch number | Supplier's own batch number from their invoice (e.g. AMPL-2026/LM-071) — typed in when goods arrive |
| Separate batches | Each purchase creates a separate batch even from same supplier at different prices |
| FIFO | Default — sell oldest batch first, but manual override per invoice line anytime |
| Batch status | ACTIVE, CONSUMED, EXPIRED, RETURNED |
| Cost per batch | Actual price paid per unit stored on each batch |

### 2.4 Sales and Invoicing

| Decision | Detail |
|---|---|
| Sale price | Freely negotiated per customer per sale — no fixed price list |
| Price suggestion | System shows: (1) default sale price pre-filled, (2) last price charged to THIS customer as reference |
| Product popup | When adding product to bill: shows current stock, all batches with expiry and cost, default price, last price to this customer |
| Cash sales | "Cash Sale" button — no party required |
| Discount | Per line item (%) AND per whole bill (Rs amount) |
| Profit | Calculated silently (cost from FIFO batch vs sale price), NEVER shown on customer invoice, only in reports |
| Profit method | FIFO (default) or Average cost — switchable from Settings anytime |
| Past invoices | Keep the method that was active when created |
| Bill Book No | Optional field — physical handwritten bill book reference |
| Post/Unpost | Invoices can be posted or left as draft |
| Invoice on bill | Product name + packing size (e.g. Confidor 250ml Bottle) |
| Credit customer footer | Previous balance, this bill, total due, paid today, balance remaining |
| Cash customer footer | No balance section shown |

### 2.5 After Saving a Bill

| Decision | Detail |
|---|---|
| After save | Bill stays visible on screen |
| Popup appears | With buttons: Print A4, Print A5, WhatsApp, Close |
| Bill list | Every invoice row has a small WhatsApp button on the side for resend |

### 2.6 Print

| Decision | Detail |
|---|---|
| Print sizes | A4 and A5 (same content, different scale) |
| Language | English only |
| Bill header | Logo + business name + address + phone |
| Customer info | Bill number, date, party name, party phone |
| PDF | Save as PDF and share via WhatsApp |

### 2.7 WhatsApp Integration

| Decision | Detail |
|---|---|
| How it works | Opens WhatsApp Web in browser with message ready — customer number auto-filled |
| Two uses | (1) After saving a bill, (2) Payment reminder from bill list |
| Button placement | On print popup AND on bill list (side button per row) |
| Invoice number | NOT shown in WhatsApp message |
| Language | Both English and Urdu in same message |
| Invoice message | "Dear {name}, total Rs {total}. Balance Rs {balance}. New Al-Ghani Traders, Railway Road Sadiqabad. 0305-2457950" + Urdu version |
| Reminder message | "Dear {name}, your outstanding balance is Rs {balance}. Please arrange payment. {company}, {phone}" + Urdu version |
| Templates | Customizable in Settings page — use variables {name}, {total}, {balance}, {company}, {phone} |
| Phone number | Stored in Settings, changeable anytime |

### 2.8 Purchasing

| Decision | Detail |
|---|---|
| Purchase Orders | Optional — create PO with expected price, confirmed at delivery |
| PO price vs actual | PO is estimate, actual price confirmed when goods arrive |
| Stock Received | Simplified — qty + batch no (supplier's) + expiry date + actual price + cartons |
| No rejected qty tracking | Just count total items and add to stock |
| Partial shipments | Supported (rare but happens) |
| Supplier's invoice number | Stored — searchable later |
| Policy field | Ignored — not tracked |
| Payment type | Advance is default, Credit optional |
| Supplier running balance | Shown on receipt printout (opening + this receipt + new balance) |
| Vehicle/driver info | Optional fields on stock receipt |

### 2.9 Supplier Payments

| Decision | Detail |
|---|---|
| Payment linking | Optional — can pay against specific invoice or just against account balance |
| Payment amount | Partial, full, or overpayment all allowed |
| Tax Deducted field | Optional — enter any amount + reason (e.g. "WHT 17%") |
| Net paid | = Gross amount minus Tax Deducted |
| Overpayment | Becomes credit on their account automatically |
| Payment methods | Cash, Bank, Cheque, Online |

### 2.10 Customer Payments

| Decision | Detail |
|---|---|
| Payment linking | Optional — can pay against specific invoice or just against account balance |
| Payment amount | Partial, full, or overpayment all allowed |
| Payment methods | Cash, Bank, Cheque, Online |

### 2.11 Returns

| Decision | Detail |
|---|---|
| Sales returns | Separate Return Bill screen — linked to original invoice optionally |
| Purchase returns | Planned but not yet built |
| Return updates stock | Stock added back to inventory |

### 2.12 Worker Khata

| Decision | Detail |
|---|---|
| Number of workers | One for now, add more anytime |
| System | Simple running ledger (NOT payslips, NOT attendance) |
| Entries | Cash Given, Salary Credit, Other — any date, no fixed schedule |
| Balance | Positive = worker owes us. Negative = we owe worker |
| Example | He takes Rs 2,000 today, Rs 1,500 tomorrow. End of month, credit salary Rs 15,000. System shows total taken vs salary |
| No EOBI | Removed |
| No attendance | Removed |
| No leave records | Removed |

### 2.13 Partners and Investors

| Decision | Detail |
|---|---|
| Add/remove | Anytime — no fixed number |
| Types | OWNER, INVESTOR, SILENT_INVESTOR |
| Transactions | Investment in, Withdrawal out, Profit share allocated |
| Profit split | Whenever you decide — pick date range, system shows profit, enter each person's share percentage (different each time, must total 100%) |
| No fixed schedule | No forced monthly/quarterly closing |
| Running balance | Total invested, total withdrawn, total profit received per partner |

### 2.14 Tax

| Decision | Detail |
|---|---|
| Sales tax on customer bill | NO — goes to expenses, not on the customer's bill |
| Tax fields | All optional — NTN, STRN stay in system but can be filled later |
| Supplier deduction | Called "Tax Deducted" — enter any amount with reason, different amounts on different invoices |
| EOBI | Removed |

### 2.15 Reports (from old Access system)

Vouchers:
- Received Payment Voucher
- Pays / Expense Voucher
- Discount Voucher
- JV Voucher
- Salary Voucher
- Direct Entry Bill

Account Reports:
- Cash Book
- All Credit Report
- All Debit Report
- Credit Sale Report
- Recovery Reports
- Profit / Loss Report
- Check Group Statement
- Crop Wise Ledger
- Report Item Sale Stock
- Trial Balance Sheet
- Daily Sale Product Wise

Product Reports:
- Stock Report Pesticide
- Stock Report Micro Foliar
- Single Item Stock Report
- Overall Stock Report
- Sale Purchase Item Report
- Products Rate List
- Purchase Report Date Wise
- Product Sale Wise Report
- Stock Amount Wise
- Purchase Products Reports

NEW report:
- Per-item profit report — each product: qty sold, cost price, sale price, profit per unit, total profit

### 2.16 Settings Page

| Setting | Detail |
|---|---|
| Company name (English + Urdu) | Changeable anytime |
| Address, city, phone | Changeable anytime — auto-used in bills and WhatsApp |
| NTN, STRN | Optional |
| Profit calculation method | FIFO or Average — switch anytime |
| Stock picking | FIFO auto or Manual — switch anytime |
| Default print size | A4 or A5 |
| WhatsApp templates | Customizable messages with variables |
| Import from Access | One-click button — select .accdb file, imports all accounts |
| Product import | Coming later |

---

## 3. PHASES BUILT

### Phase 1-2: Foundation + Inventory

What was delivered:
- Database models (39 tables), seed data
- Main window, sidebar, dashboard
- Product register with add/edit forms
- Batch tracking view
- Stock alerts (low stock, expiry, overstock)
- Stock adjustments

### Phase 3: Sales and Invoicing

What was delivered:
- Sales invoice list with KPI cards (Total Invoiced, Total Received, Outstanding, Count)
- New Invoice form with customer dropdown, date, season
- Product lines with qty, price, discount %, tax %
- FIFO auto-selection showing batch info with expiry
- Live total calculation
- Save and stock deduction
- Receive Payment dialog per invoice
- Recovery Report tab with aging buckets (Current, 30, 60, 90+ days)
- Print PDF button (requires reportlab)
- Customers and Suppliers management with add/edit forms

### Phase 4: Purchase + Workers + Partners

What was delivered:
- Updated database models with carton fields, purchase tables, worker khata, partners
- Updated product form with carton option, units per carton, carton price
- Stock Received view — receive goods with batch no, expiry, cartons, actual price
- Purchase controller with PO, receipt, and supplier payment logic
- Worker Khata — simple running ledger with Cash Given, Salary Credit, Other Entry
- Partners and Investors — investments, withdrawals, flexible profit sharing with percentage entry
- Sidebar reorganized: Trading, Parties, Stock, Business, Accounts, Reports & Settings sections

### Phase 5: Unified Accounts + Settings

What was delivered:
- Unified Account model (code, name, type, mobile, phone, address, area, city, region, opening balance Dr/Cr)
- AccountTransaction ledger — every financial movement linked to an account
- Voucher model — RECEIVED, PAYMENT, EXPENSE, DISCOUNT, JV, SALARY types
- Accounts list view with type filters and colour coding
- Party Ledger view — date range filter, running balance, Dr/Cr totals
- Settings page — company info, WhatsApp templates, preferences (profit method, stock picking, print size)
- Import Data tab — one-click Access database import with account type auto-detection
- Import button imports from .accdb or .mdb files

---

## 4. BUGS FOUND AND FIXED

| Bug | Fix |
|---|---|
| PyQt6-Qt6Svg package not found | Not a real package — SVG is built into PyQt6. Import made safe with try/except fallback |
| StatusBadge import error | Renamed to Badge in new theme. Added backward-compat alias |
| Decimal vs float type errors | All database Numeric fields wrapped with float() before arithmetic |
| DetachedInstanceError | get_all_items() and get_batches() now return plain dicts with relationships resolved while session is open |
| MetricCard unexpected keyword 'color' | Widget uses 'accent=' not 'color='. Fixed in stock_alerts and dashboard |
| Batch ORM access after session close | All batch attribute access changed to dict-style b.get('item_name') etc |
| Dashboard batch expiry query | Changed from direct ORM query to using InventoryController.get_batches() which returns dicts |
| Stray parenthesis in imports | Fixed multiline import statements |
| Remaining emojis | Comprehensive regex removal across all .py files — verified zero emoji remain |
| User running from old folder | Instructions to delete old folder and use new one |
| PyQt6 not found | User needed to reinstall: pip install PyQt6 SQLAlchemy qtawesome |

---

## 5. SUPPLIER INVOICE ANALYSIS

Analysed 4 real supplier invoices:

### Five Brother Agro Services (Invoice 10000799, 23-Apr-2026)
- Products: EAGLE 2.5% EC 01LTR (24 qty, Rs 750), MALYAMATE 42% EC 800ML (24 qty, Rs 890)
- Policy: ONE DAY
- Batch No printed: AMPL-2026/LM-071, E-19-2/26
- GST: Rs 0 (not charged)
- Shows running balance: Opening Rs 72,640 + This Invoice Rs 39,360 = Net Rs 112,000

### Fertiscience (Invoice 1101001291, 26-Feb-2025)
- Products: ADARMAN PLUS 5KG (6 qty, GSV Rs 16,080, 35% discount), ORVAX 96%EC 800ML (12 qty, GSV Rs 50,400, 30% discount)
- Uses GSV (Gross Sale Value) and NSV (Net Sale Value after discount)
- Discount given per product line
- Batch No: 20250115, 24RFA4946

### Sungro Private Limited (Invoice SISCR/2026/08832, 03-Apr-2026)
- Product: ZEGA 2.5 EC 01 LTR (12 qty, Rs 900 each)
- Note: "All prices inclusive of taxes"
- Carton/Bag: 1
- Policy: NRSP-25-26 SC
- Batch No: SPL2616LM

### Key findings from invoices:
- All suppliers provide batch numbers on their invoices
- Discounts are per product line (not per invoice)
- Some suppliers include GST, some say "prices inclusive of taxes"
- Carton/bags count shown separately
- Running balance shown (Five Brother)
- Policy field varies (ONE DAY, DPL, SC-2025) — user says ignore this field

---

## 6. OLD ACCESS DATABASE ANALYSIS

Database file: Tahafuz-26_be.accdb (13MB backend)

### Account types found:
- Cash, Party, Bank (main types in old system)
- New system adds: CUSTOMER, SUPPLIER, EXPENSE, COMMITTEE, MISCELLANEOUS, OTHER

### Account breakdown:
- 2 banks: Meezan Bank, Bank Alflah
- ~8 expense accounts: Rent, Bilti, Labour, Drilling, Zakat, Sadqa, Expenses
- Special: Committee, Miscellaneous, Purchase Account, Profit, Stock accounts
- ~26 suppliers: Sungro, Fertiscience, Five Brother, Popular Agro, Taibah, Leader Ag, etc.
- ~350+ customers

### Data volume:
- 391 accounts
- 507 products with all prices (GPRate, GSRate, MRP, FRP)
- 1,278 sale bills with all line items
- 106 purchase records
- 21 return bills
- 27,007 transaction records (2024, 2025, 2026)

### Fields found in old system:
- Account: AccountNumber, AccountName, AccountType, Mobile, Address, City, Area, OpenBalanceDr, OpenBalanceCr, Khata
- Items: Code, Name, PackingType, GoodsType, MRP, FRP, SaleRate, PurRate, AVG, Company, Barcode
- Sale Bill: Code, Product Name, Pack, Comp, Stock, FRP, Exp, Pur Rate, Qty, Rate, %, Total, Gross Amt, Received, Dis, Net Rs, Bill Book No
- Purchase: Code, Product Name, Pack, Qty, MRP, FRP, Commission, AVG, Avg.R, Total Rs

---

## 7. CODE AUDIT FINDINGS (Separately Built Version)

Full 13-section audit completed on the AlGhani_ERP_Complete.tar.gz codebase (28 files, 4,085 lines).

### Critical Issues:
1. No try/except/rollback in _save() — data corruption risk on any exception mid-save
2. Invoice numbering uses count()+1 — race condition, collision risk
3. N+1 query in ProductPopup (507 sequential queries per customer)
4. 38 bare get_session() calls with no context manager — session leak risk

### Important Issues:
- No service/business logic layer — all logic in UI event handlers
- Balance calculation duplicated in 3 files
- All pages loaded at startup (not lazy)
- No database indexes on transactions(account_id, fiscal_year)
- 0% test coverage, 3% type hint coverage
- 7 of 14 screens are Placeholder stubs
- DRY violations: cell() helper redefined inside loop, account search duplicated in 2 files
- Deprecated session.query(Model).get(id) usage

### Recommended Fixes:
- Wrap _save() in try/except with rollback
- Use max(id)+1 or database sequence for invoice numbers
- Replace N+1 with single subquery for last prices
- Use context managers for all sessions
- Extract SalesService class for business logic
- Add debounce timer on balance queries
- Pin dependency versions exactly
- Add indexes on hot query columns

---

## 8. FILE STRUCTURE (Latest)

```
alghani_erp/
├── main.py
├── config.py (if using audited version)
├── run.bat
├── requirements.txt
├── database/
│   ├── models.py (548+ lines — all tables)
│   ├── db.py (session management, seed data)
│   └── __init__.py
├── ui/
│   ├── main_window.py (page router)
│   ├── styles/theme.py
│   └── widgets/
│       ├── common.py (PageHeader, SearchBar, Badge, MetricCard, AlertRow, Toast, etc.)
│       └── sidebar.py (NAV_ITEMS, SVG icons)
├── modules/
│   ├── dashboard/dashboard_view.py
│   ├── inventory/
│   │   ├── controllers/inventory_controller.py
│   │   └── views/
│   │       ├── items_list.py
│   │       ├── item_form.py (carton fields, two prices)
│   │       ├── batch_tracking.py
│   │       ├── stock_alerts.py
│   │       └── stock_adjustments.py
│   ├── sales/
│   │   ├── controllers/sales_controller.py
│   │   └── views/
│   │       ├── sales_view.py (invoice list + recovery report)
│   │       ├── invoice_form.py (FIFO, line items)
│   │       └── pdf_generator.py (reportlab)
│   ├── purchases/
│   │   ├── controllers/purchase_controller.py
│   │   └── views/stock_received_view.py
│   ├── parties/views/parties_view.py (customers + suppliers)
│   ├── accounts/
│   │   ├── controllers/accounts_controller.py (unified accounts, import from Access)
│   │   └── views/
│   │       ├── accounts_view.py (account list + add/edit form)
│   │       └── ledger_view.py (party statement)
│   ├── workers/views/worker_khata_view.py
│   ├── partners/views/partners_view.py
│   ├── settings/views/settings_view.py (company, WhatsApp, preferences, import)
│   └── reports/views/ (coming next)
```

---

## 9. PENDING ITEMS (NOT YET BUILT)

### Sales Invoice Update:
- [ ] Unit/carton selling per invoice line
- [ ] Product popup with stock, batches, last price per customer
- [ ] Cash Sale button
- [ ] Discount per line + per bill
- [ ] Print A4/A5 popup after save
- [ ] WhatsApp button on popup and bill list

### Vouchers:
- [ ] Received Payment Voucher
- [ ] Expense/Payment Voucher
- [ ] Discount Voucher
- [ ] JV Voucher (exists in audited version)
- [ ] Salary Voucher
- [ ] Direct Entry Bill

### Reports (all 20+):
- [ ] Cash Book
- [ ] All Credit Report / All Debit Report
- [ ] Credit Sale Report
- [ ] Recovery Reports
- [ ] Profit/Loss Report
- [ ] Check Group Statement
- [ ] Crop Wise Ledger
- [ ] Trial Balance Sheet
- [ ] Daily Sale Product Wise
- [ ] Stock Report Pesticide
- [ ] Stock Report Micro Foliar
- [ ] Single Item Stock Report
- [ ] Overall Stock Report
- [ ] Sale Purchase Item Report
- [ ] Products Rate List
- [ ] Purchase Report Date Wise
- [ ] Product Sale Wise Report
- [ ] Stock Amount Wise
- [ ] Purchase Products Reports
- [ ] Per-item profit report

### Other:
- [ ] Purchase Orders screen (controller exists, UI pending)
- [ ] Supplier Payments screen with tax deduction
- [ ] Sales Returns screen
- [ ] Purchase Returns screen
- [ ] Product import from Access
- [ ] MRP, FRP, Commission fields on sale and purchase forms
- [ ] Bill Book No field on sale invoice
- [ ] Post/Unpost functionality on invoices
- [ ] Print bill with payment history for credit customers
- [ ] SMS integration (user said no for now, wants it eventually)
- [ ] Apply all audit fixes (rollback safety, session management, N+1 queries, invoice numbering)

---

## 10. TECHNICAL REQUIREMENTS

```
PyQt6>=6.5.0
SQLAlchemy>=2.0.0
qtawesome>=1.3.0
reportlab>=4.0.0
```

Python version: 3.14 (user's current installation)
OS: Windows
Database: SQLite with WAL mode
Print: A4 and A5 via reportlab PDF generation

---

## 11. COMPLETE Q&A SESSIONS — CHRONOLOGICAL

### Session 1: Initial Planning (24 Apr 2026)

User said "continue" to start Phase 2 after Phase 1 database was built.
Phase 2 delivered: Main window, sidebar, dashboard, inventory screens.

### Session 2: Stock Tracking and Alerts (24 Apr 2026)

User requested: "Stock tracking alerts for low amounts of products, expiry date tracking alert as it's about to expire and more"

8 Smart Alerts designed:
1. Low stock alert — product drops below reorder level
2. Expiry date alert — batches approaching or past expiry
3. Overstock alert — above max stock level
4. Slow-moving products — calculates months to sell at current rate
5. Batch-wise selling (FIFO) — auto-picks oldest batch
6. Price change alert — supplier price changed since last order
7. Reorder suggestion — calculates when stock will run out
8. Season comparison — Kharif vs Rabi sales per product

### Session 3: Customization Deep Dive (24 Apr 2026)

User provided 11 customization requests. Each discussed with Q&A:

Q: Make FIFO optional — Done. Setting added. FIFO default, manual override per line.

Q: Payment-invoice linking optional — Done. Record against overall balance or link to specific invoice.

Q: Advance payment for suppliers default — Done. Advance is default, credit is exception.

Q: Stock received items — simplified:
- Q: When goods arrive what do you do? A: "Just count total items and add to stock"
- Q: Partial shipments? A: "Rarely but it happens"
- Q: Check expiry dates? A: "Yes always"
- Decision: Remove accepted/rejected qty. Keep expiry. Keep partial shipment.

Q: Tax fields — explained Sales Tax, Withholding Tax, EOBI:
- Q: Do you charge tax? A: "I do but add to expenses, remove from sale bill, add discount"
- Q: Registered for tax? A: "Not sure"
- Decision: No tax on customer bill. Supplier gets "deduction" field. All tax fields optional.

Q: Remove attendance — Done.
Q: Remove leave records — Done.
Q: Payslips — All fields optional.
Q: Partner shares — Flexible, no fixed schedule, add/remove anytime.

### Session 4: Worker System (24 Apr 2026)

- Q: How pay workers? A: "Mix of monthly and daily"
- Q: How many workers? A: "Not fixed, mostly one"
- Q: Salary advances? A: "He owes us money, takes cash throughout month"
- Decision: Simple running ledger, not payslips.

### Session 5: FIFO on Bill (24 Apr 2026)

User: "Make a selection on bill default FIFO but manual anytime I want"
Decision: Auto-pick oldest batch, dropdown to switch any batch per line.

### Session 6: Profit Calculation (24 Apr 2026)

User asked about different batch prices for same product.
Three methods explained: Batch cost/FIFO, Average cost, Last price.

- Q: Which method default? A: "Both options"
- Q: See profit on invoice? A: "No, just in reports"
- Q: What profit views? A: "Per item profit"
- Decision: FIFO default, Average switchable. Profit hidden from invoices.

User then asked: "What if bought from same supplier at different prices?"
Answer: Each purchase = separate batch. FIFO picks oldest.

### Session 7: Sale Price and Pricing (24 Apr 2026)

- Q: Different prices to different customers? A: "Mostly I negotiate"
- Q: How decide sale price? A: "Mix of negotiation and markup"
- Q: Different discount rates? A: "Case by case"
- Decision: Default price auto-fills, freely changeable. No fixed customer discounts.

### Session 8: Sale Bill Details (24 Apr 2026)

- Q: What info when picking product? A: "Everything — price, stock, batches, last sale price to this customer"
- Q: Cash sales? A: "Both — sometimes cash, sometimes party name"
- Q: How give bills? A: "Both print and PDF"

### Session 9: Printing (24 Apr 2026)

- Q: Printer? A: "Both A4 and A5"
- Q: Language? A: "English only"
- Q: Credit customer bottom? A: "Payment history"
- Q: Returning customer price? A: "Show last price as reference, default pre-fills"
- Q: Bill top? A: "Logo + name + address + phone"
- Q: Customer info? A: "Bill number, date, party name, party phone"
- Q: Product listing? A: "Product name + packing size"
- Q: Previous balance? A: "Only for credit customers"

### Session 10: After Save (Current Session)

User chose: Stay on saved bill, popup appears with Print A4, Print A5, WhatsApp, Close.

### Session 11: Carton/Pack Selling (Current Session)

- Q: Buy/store in bottles or cartons? A: "Both"
- Q: Open cartons and sell loose? A: "All the time"
- Q: Price different for carton vs unit? A: "Sometimes different sometimes same"
- Q: All products have cartons? A: "Only some, but most products (more than half)"
- Q: Count in cartons or units when receiving? A: "In cartons with some exceptions"
- Q: Where does sale price come from? A: "Set unit price and carton price per product, system pre-fills, can change"
- Q: Stock report display? A: "Show both — 78 bottles and 6 cartons"
- Q: Customer invoice shows? A: "Both base unit and carton"

### Session 12: Supplier Invoices (Current Session)

User uploaded 4 invoices from Five Brother, Fertiscience, Sungro.

- Supplier invoice number: "Stored"
- Policy field: "Ignored"
- Partial/full/overpayment: "Sometime over pay sometime partial or nothing"
- Partners rigid? A: "Make it so I can add or remove them, no need to be rigid"
- Pack size auto-calculate: "Give option when adding product"
- PO with expected price confirmed at delivery: "That works, don't skip"
- Supplier's own invoice number stored: Explained and confirmed "yes"
- Batch numbers: "Just one" (supplier's number)

### Session 13: Tax on Supplier Payment (Current Session)

User: "Can be called tax, I don't know enough"
Decision: Called "Tax Deducted" on form.

### Session 14: Per-Item Profit (Current Session)

User: "Per-item profit report what is it? Explain"
Explained with table example showing product, qty sold, cost, sale, profit per unit, total.
User understood.

### Session 15: Worker Count (Current Session)

User: "Only one for now, add option to add more"

### Session 16: WhatsApp (Current Session)

- Q: What to send? A: "Invoice PDF + payment reminder + text message"
- Q: How? A: "WhatsApp Web, desktop if possible"
- Q: Message content? A: "PDF and text: Dear Name, total Rs X. Balance Rs X."
- Q: Phone auto? A: "Automatically from customer"
- Q: Language? A: "Both English and Urdu"
- Q: Invoice number in message? A: "No"
- Q: Button placement? A: "Popup AND bill list"
- Q: Phone changeable? A: "Yes, in Settings, anytime"
- Q: Old SMS buttons used? A: "No I don't and yes I want it now"

### Session 17: Old Access Screenshots (Current Session)

User uploaded 9 screenshots. All analysed and documented.

### Session 18: Accounts Discussion (Current Session)

- Q: Account type in old system? A: "No but I want it in new"
- Q: Bilti A/C? A: "Yes, freight/transport"
- Q: Committee Account? A: "Yes, saving committee"
- Q: Code auto or self? A: "Self-created but want auto-generate now as option"
- Q: Search style same? A: "Yes"

### Session 19: Code Audit (Current Session)

User uploaded files.zip with separate codebase. Full 13-section audit completed.

### Session 20: Database Import (Current Session)

User uploaded all Access database files (5 files).
Decision: Import button in Settings for later. Not importing now.

### Session 21: Export and Recap (Current Session)

User asked how to export conversation. Instructions given.
User asked for complete recap document. This document created.

---

## 12. ERRORS AND SOLUTIONS LOG

| # | Error | Cause | Fix |
|---|---|---|---|
| 1 | No module named 'PyQt6' | Not installed | pip install PyQt6 SQLAlchemy qtawesome |
| 2 | cannot import 'StatusBadge' | Renamed to Badge | Added alias, later fixed all imports |
| 3 | Decimal * float type error | SQLAlchemy Numeric returns Decimal | Wrapped with float() |
| 4 | DetachedInstanceError | Lazy load after session close | Return dicts instead of ORM objects |
| 5 | dict has no attribute 'item' | Dict access with ORM syntax | Changed to b.get('item_name') |
| 6 | MetricCard unexpected 'color' | Parameter is 'accent' | Changed color= to accent= |
| 7 | PyQt6-Qt6Svg not found | Package doesn't exist | Skip command, SVG built into PyQt6 |
| 8 | Wrong folder | Running from old v3_template | Delete old, extract new zip |
| 9 | Dashboard Decimal error | Same as #3 | Same fix, float() wrapper |
| 10 | Format error on sale_price | Decimal formatting | Changed to float() then dict access |

---

## 13. FILES DELIVERED

| Phase | Filename | Contents |
|---|---|---|
| Phase 1 | alghani_erp_phase1.tar.gz | Database models, seed data, config |
| Phase 2 | alghani_erp_v3_template.zip | Main window, sidebar, dashboard, inventory |
| Phase 3 | alghani_erp_phase3.zip | Sales, payments, recovery report, parties |
| Phase 4 | alghani_erp_phase4.zip | Purchases, worker khata, partners, carton fields |
| Phase 5 | alghani_erp_phase5.zip | Accounts, ledger, settings, import button |
| Recap | AlGhani_ERP_Complete_Recap.md | This document |

---

## 14. NEXT STEPS (WHEN READY)

Finish discussing old system screens:
- Sale bill columns (FRP, Pur Rate, Commission)
- Stock purchase columns (MRP, FRP, Commission, AVG)
- JV Voucher design
- Return bill design
- All 20+ reports
- Vouchers (Expense, Discount, Salary)

Then build:
1. Updated sale invoice with all planned features
2. WhatsApp integration
3. All vouchers
4. All 20+ reports
5. Import products from Access
6. Apply all audit fixes

---

*Document generated: 9 May 2026*
*Conversation span: 24 April 2026 to 9 May 2026*
*Total messages: 80+*
*Total code: ~8,000+ lines across 61 Python files*
*Total phases delivered: 5*
*Total bugs fixed: 10*
*Total Q&A sessions: 21*
*Total supplier invoices analysed: 4*
*Total old Access screenshots analysed: 9*
*Total accounts in old database: 392*
*Total products in old database: 507*
*Total transactions in old database: 27,007*
