# Al-Ghani ERP Full Thread Recap - Current Single Document

Audit note: This is a source/handoff recap from an earlier active project thread. Use it for workflow rules, UI behavior, business logic, audit lessons, one-click setup lessons, report requirements, and operational safety details. The stack, path, database, and runtime details in this file do not override the current production plan in `SKILL.md`, `ERP_MASTER_PLAN.md`, `DIRECTORY_STRUCTURE.md`, and `docs/01` through `docs/32`.

Date written: 2026-05-09  
Project path discussed: `C:\xampp\htdocs\alghani`  
Current workspace path where this document was created: `C:\Users\SMART\Documents\Codex\2026-04-26\i-was-talking-to-you-on`  

This document is a consolidated recap of the conversation, decisions, workflow rules, UI notes, audit work, implementation status, and open items for the Al-Ghani ERP project. It is written as a current handoff/reference document, not as a perfect transcript. Repeated short messages like "continue", "next", "do it", "approved", and typo variants are recorded as workflow signals in the timeline.

Secrets note: login passwords, APP_KEY, database passwords, and other credentials are intentionally not written here. The thread included password reset and login testing work, but this document should remain safe to keep in project docs or share between devices.

---

## 1. Project Context

- The active project is a Laravel 12 / PHP 8.2 / MySQL / XAMPP ERP with a React frontend served from Laravel.
- The business is New Al-Ghani Traders.
- The app is intended for real shop use, with strong concern for preserving current working business behavior.
- The frontend has been progressively reshaped to feel closer to the old MS Access ERP while keeping modern web behavior.
- The current operation target for v1 is owner-only login. Earlier staff/role hardening was discussed, but the user clarified that everyone who logs in is owner for v1.
- Two-device shop operation is likely, but not a full LAN/multi-branch system. "Not LAN" was stated for broad network access, while two devices remain a practical target.
- Real business data must not be touched destructively without explicit approval.

---

## 2. Standing Decisions

### Data Safety

- Do not touch, rewrite, delete, or clean live business data without asking.
- Browser workflow posting tests on live data require explicit approval.
- Use safe test database for automated tests whenever possible.
- Live workflow smoke scripts should use rollback or plan mode unless explicitly approved.
- Backups and restore verification are required before go-live-level database work.

### Login And Roles

- Login exists.
- For v1, every login user is considered owner.
- Staff permission hardening is not active scope right now.
- Owner password was reset safely during troubleshooting, but credentials should not be written into long-lived docs.

### Frontend Direction

- Keep existing working frontend behavior.
- Merge/modernize design while preserving practical daily shop workflows.
- Old MS Access screens are references for feeling, density, field order, and quick keyboard use, not exact pixel copies.
- Use separate code files per screen instead of one giant `views.jsx`.
- Current React screens live in `public/app/*.jsx`.
- Generated Vite entry is created by `scripts/build-frontend-entry.mjs`.
- No fake fallback data.
- Browser display can round/hide decimals for readability, but backend decimal accuracy must remain.
- Tables should size columns by content, not equal widths.
- UI should avoid text overlap and fit pills/labels properly.
- Forms such as customers, suppliers, workers, and products should open as in-app modal windows like MS Access forms, not browser tabs.

### One-Click/XAMPP Operation

- Project should run from a one-click Windows desktop shortcut.
- XAMPP is the current runtime target.
- HTTPS `https://alghani.local/` was installed and Apache restart completed.
- Google Drive is the backup target. It appeared as drive `G:` in the user's file explorer.
- The one-click shortcut can open Chrome in app/fullscreen-like mode, but true browser chrome hiding depends on Chrome app/kiosk/fullscreen behavior.
- Docker was discussed later as an optional one-click style packaging tool, but current project remains XAMPP/Windows.

### Backup Direction

- Google Drive backup is desired.
- Backups should be encrypted/verified.
- Backup path must not point into public web folders.
- Restore verification should be meaningful, not just "file imported".
- Pre-restore backups should be protected.

---

## 3. Initial UI Merge And Template Discussion

The user started by asking to merge the current frontend with an existing front-end design/template:

- Keep what already works in the existing frontend.
- Add missing template functions.
- The sidebar and navbar had a corner/shape in the current app that the template did not have; keep or reconcile thoughtfully.
- Remove horizontal separator lines below the logo and settings areas.
- Make the shell more modern.

Browser comments were then provided:

- Logout area: add padding for icon.
- Settings screen: add a back button.
- Sale bill party search: icon was outside; fix layout.
- Purchase entry supplier/product area: user did not like or understand the current layout; reference old image and ask questions.
- JV voucher recent/history area: add toggle switch.
- JV new voucher layout: make it more like old Access reference but without the side search field.
- Stock adjustment: "new adjustment toggle" should also be handled.

---

## 4. Device Handoff And Conversation Import

The user asked how to import the conversation/context from another device.

Outcome:

- We discussed using a handoff/export document.
- The user had a `CONVERSATION_EXPORT.txt` in the old Codex/figma-plugin folder.
- The handoff should include current project path, goals, constraints, and active plans.
- Large project folder transfer was discussed.
- User asked whether XAMPP should be installed first on the other device.
- Best compression option was discussed. The user showed Windows compression options including ZIP, 7z, and TAR.
- Recommendation direction: for Windows transfer, 7z is usually best for large folders; ZIP is simplest; do not compress live database without backup/export clarity.

---

## 5. One-Click Desktop Shortcut Plan

The user asked to plan all details to make the project run with one click from a desktop shortcut, asking questions until both sides were sure.

High-level plan:

- XAMPP installed.
- Project located under XAMPP, currently `C:\xampp\htdocs\alghani`.
- Apache and MySQL start automatically or via script.
- Shortcut runs a PowerShell startup script.
- Script checks Apache/MySQL, starts them if needed, checks app health, opens browser.
- HTTPS local host alias `alghani.local` is preferred.
- Google Drive backups configured.
- Avoid touching live business data during setup.
- Restore verification and safe tests before go-live.

Important implementation/ops notes:

- `Install-XamppVHostHttps.ps1` was run by the user.
- It created backups of Apache config and hosts file.
- It configured `https://alghani.local/` for `C:\xampp\htdocs\alghani\public`.
- Apache restart was completed and the user said it took effect.

---

## 6. Sale Invoice Workflow Plan

The user provided a detailed plan and asked to implement it.

### Payment Mode

- Cash and Credit both available.
- Credit sale requires selected party/customer before posting.
- Cash sale may be without party or with selected party.
- Cash sale without party shows/posts as `Cash Sale`, never blank.
- Cash sale with selected party posts to that party ledger.

### Party Search

- Party search optional on Cash.
- Party search required on Credit.
- Typing party and pressing Tab:
  - if one clear match, select/autofill it
  - otherwise open picker/results.
- Selecting party shows/autofills:
  - name
  - mobile
  - current balance
  - recent bills/last prices where available.

### Bill Book / Sale Number

- Old Access used `SaleNo`; new ERP uses `Bill Book #` / invoice number concepts.
- Physical bill book number is optional.
- Digits only.
- Valid range originally planned as `1` to `9999`.
- Later user asked to remove placeholder text `1-9999`.
- No duplicate check required for physical bill book number.

### Product Entry

- Separate `Code` and `Product Name` search fields.
- Both can search code/name.
- Name search uses contains-word matching.
- Product results should show:
  - code
  - name
  - pack
  - supplier/company
  - stock
  - sale rate
  - batch/expiry hint.
- Tab after code/name:
  - exact or unique match autofills product
  - multiple matches opens picker.
- Dropdown supports Arrow Up/Down, Enter, Esc.

### Sale Line Autofill

- On product selection, fill useful data:
  - code
  - product name
  - pack
  - current stock
  - default sale unit
  - default FIFO batch
  - batch expiry/available qty
  - price
  - last party price first if available
  - otherwise product sale price.
- FIFO batch default.
- Manual batch override allowed.

### Line Behavior

- Next empty line appears automatically only after current last line has enough data to calculate amount.
- Extra blank lines stay visible for entry but ignored on save/post.
- Enter behaves like Tab across line fields.
- After completing a valid line, focus moves to next empty product/code field.
- User later remembered a convenience rule:
  - If owner enters a line total amount, unit price/rate should automatically calculate.
  - Same useful sale behavior should also apply to purchase where relevant.

### Totals

- Show key totals near top was discussed, but later user asked what the top Lines/Qty/Gross/Net card was for and then the later Sale Bill UI plan removed it from the top.
- Final direction:
  - remove top Lines/Qty/Gross/Net card on Sale Bill
  - totals in bottom sticky summary only.

### Posting

- Normal Sale Post requires confirmation every time.
- Confirmation is small dialog.
- Enter confirms; Esc cancels.
- After successful post: Print, New, Stay choices.
- A5 invoice print remains main print flow.

### Draft Recovery

- Sale uses local browser draft recovery.
- Show Restore Draft / Discard banner.
- Clear local draft immediately after successful save/post.

---

## 7. Purchase Entry Workflow Plan

The user requested Purchase Entry follow sale behavior wherever applicable.

### Supplier Selection

- Use supplier search and dropdown/list access.
- Typing supplier and pressing Tab:
  - unique match selects/autofills
  - multiple matches opens picker/results.
- Supplier selection shows:
  - supplier name/code
  - current balance
  - recent purchases
  - useful last product price context.
- Dealers can both buy from and sell to the shop, so account roles must allow customer/supplier/dealer overlap.

### Supplier Invoice Short Reference

- Store only short digits, not full invoice text.
- Digits only.
- Length 1 to 6 digits.
- Optional.
- Warn on Post Purchase if missing.
- Warning appears on post only, not while typing.

### Product Entry

- Hybrid picker:
  - keep row search
  - add product browser/list panel for fast lookup.
- Separate Code and Product Name fields.
- Both search code/name.
- Filters include category, supplier/company, stock status, expiry/batch status, and supported product filters.

### Purchase Line Autofill

- On product selection, fill:
  - code
  - product name
  - pack
  - current stock
  - current GP/commission/MRP/FRP/product prices.
- Batch number and expiry manual on purchase.
- Product master price changes require explicit warning/confirmation.

### Commission Field

- User selected the `Comm.` column and asked what it means.
- If it means commission, label should clearly show amount and percent can be written here.
- It became `Comm Rs/%` direction.

### Avg.R / Expected Sale Rate

- User provided handwritten and old Access screenshots.
- In old Purchase Entry, `Avg.R` / `Avg.Rate` is the expected sale rate.
- Owner enters Avg.R as expected sale price/rate during purchase.
- ERP should use it to calculate expected profit.
- Reports/graphs should compare actual profit vs expected profit.
- Product register shows `Avg.R`.

### Line Behavior

- Next empty purchase line appears automatically only after current line can calculate amount.
- Blank lines ignored on save/post.
- Enter behaves like Tab.
- Arrow/Enter/Esc work in dropdowns.

### Posting

- Purchase Post requires confirmation every time.
- If supplier invoice short reference missing, include warning in confirmation.
- If product master prices will change, include separate clear warning before confirm.
- Enter confirms; Esc cancels.
- After successful post: Print, New, Stay.

### Bottom Summary

- User asked purchase bottom summary/payment sources section to stick to bottom of screen.
- User selected behavior option `2` during that discussion. Context implied sticky bottom behavior within screen, not redesigning it immediately.

---

## 8. Journal Voucher Workflow Plan

Old Access reference was provided for Journal Voucher.

Direction:

- Use Access-inspired stacked layout:
  - Debitor Account section
  - Creditor Account section
  - amount/detail section
  - preview section.
- Search accounts by:
  - account code
  - name
  - mobile where available.
- Tab unique-match autofills.
- Multiple matches open picker/results.
- Selecting account shows current balance.
- Show debit/credit preview before post.
- Post confirmation required.
- Enter confirms; Esc cancels.
- After post, switch or offer switch to History.
- Local browser draft recovery for JV.
- Clear local draft after successful post.

Later implementation issue:

- User reported "i can't write anything in jv".
- Browser smoke reproduced that amount field accepted typing but debit/credit account fields did not.
- Root cause found:
  - `AccSearch` was defined as a nested React component inside `JVVouchersWorkflow`.
  - Every focus/search state change recreated the component type.
  - React remounted the input and dropped focus.
- Fix:
  - Convert nested `AccSearch` component into stable render function `renderAccSearch`.
  - Add direct text/backspace/delete/paste handlers.
  - Rebuild frontend.
- Verification:
  - `npm run build` passed.
  - Frontend browser workflow smoke passed.
  - JV typing check passed with debit input accepting `cash` and amount accepting `123`.
  - Safe tests passed: 91 tests, 728 assertions.

---

## 9. Shared Workflow Rules

These are the ERP "workflow rules", sometimes also called line rules, autofill rules, entry rules, or business workflow rules.

Shared rules discussed:

- No safe label should be blank:
  - Cash walk-in sale shows `Cash Sale`.
  - Credit sale requires selected party.
- Keyboard-first behavior:
  - Enter moves like Tab in forms/grids.
  - Arrow/Enter/Esc control dropdowns.
  - Tab on search fields triggers unique-match autofill.
- Validation:
  - Inline field errors plus short toast summary.
  - Posting confirmations are dialogs, not toasts.
- Tables:
  - Fit screen first.
  - No text overlap.
  - Horizontal scroll only as last resort.
- Data:
  - No fake fallback data.
  - Autofill must come from real API/product/account data.
  - If data cannot load, show clear error and block posting.
- Decimal handling:
  - Backend keeps decimal accuracy.
  - Frontend should show whole numbers where cleaner.
  - Frontend display should be concise, not full 0.000000 values.

---

## 10. Sale Bill Access-Style UI Plan

The user gave detailed explanation of old MS Access Sale Invoice reference.

### Header

- Date format should display like `25-Apr-26`.
- DB should still store normal date.
- Old screen fields:
  - Date
  - SaleNo
  - `(New)` auto-generated number
  - account title code/name
  - customer detail fields
  - product line grid
  - gross/received/discount/net.
- New ERP should show:
  - SaleNo / auto invoice number
  - optional physical Bill Book #
  - Cash/Credit toggle
  - season segmented control.
- Season select should be ratio/segmented selection, not normal dropdown.
- Season options later loaded from Settings lookup, always include None.

### Party / Customer Area

- Replace one combined PARTY field with separate:
  - Account Code
  - Account Name.
- Typing code autofills name.
- Typing name autofills code.
- Add three printable customer detail fields for manual name/mobile/address/message text.
- Cash sale can remain without account and prints/posts as `Cash Sale`.
- Credit sale requires selected account.
- Customer name/detail fields are for custom writing, numbers, messages, or manual details.

### Product Grid

- Keep current Sale Bill columns as default.
- Use content-based widths:
  - narrow Code/Qty/Rate/Disc/Total
  - wider Product.
- No horizontal overflow unless unavoidable.
- Keep editable line Amount:
  - entering total recalculates whole-rupee rate.
- Product browser opens as toggle side/panel, not always visible.
- More visible product rows are desired, like old Access.
- User complained only one line was visible at one point; a change was made and later reversed because it did not match desired old ERP feel.

### Unit Dropdown

- Sale Bill unit dropdown must exist.
- Qty/rate follow selected unit.
- If Unit:
  - qty/rate are per unit.
- If Carton/Pack:
  - qty/rate are per carton/pack
  - stock deducts converted base units.
- Show readable stock breakdown such as `2 cartons + 3 units`.
- Disable non-unit options when conversion missing.

### Bill Actions

- `Party Wise Over All Bill`:
  - opens current-FY party bill list
  - full invoice preview pane
  - click bills one by one
  - actions: open/edit, print A5, print summary/export.
- Posted bill edit:
  - no delete button for posted bills
  - owner-confirmed replacement
  - audit history retained.
- Pending Un-post means drafts/unposted bills only.

---

## 11. Return Screens

The user wanted Sales Return and Purchase Return to be more like sale/purchase screens or old Access references.

### Sales Return

- Reference old MS Access return bill.
- Should be denser and more like Sale/Purchase layout.
- Current form had overlapping issues and was fixed.
- Date field matters here too.
- Settlement options discussed:
  - credit balance
  - cash/bank where applicable.
- Sales return should restock and credit customer balance correctly.

### Purchase Return

- Should match Purchase/Sale behavior where applicable.
- Current form had overlap issues and was fixed.
- Needs supplier, product, qty, rate, tax/reason fields.
- Should not allow returning above original purchase where linked.
- Cash/bank settlement ledger side must be correct.

---

## 12. Product Register / Product Entry

The user asked where units are entered in Product Entry.

Decision:

- Product units belong in Product Register/Add Product form.
- There should be fields for:
  - Pack / Size
  - base unit
  - carton/pack conversion if applicable
  - sale and purchase rates
  - GP/GS/MRP/FRP/Avg.R.
- Packing Sizes should be manageable in Settings first, so Product Entry can use clean lookup values.

User provided old Access references:

- New Product Register should be vertical and centered like old Access style.
- Product and account forms should feel like Access modal windows.

Product Register table UI decisions:

- Columns should take space according to content, not equal widths.
- Pills must fit.
- There is enough space; make table cleaner and better.
- Same dynamic table sizing rule should apply across ERP, not just Product Register.
- Hide excessive decimals from frontend views while keeping backend decimals.

Avg Cost discussion:

- User asked what `Avg Cost` means.
- Explanation:
  - It is calculated from remaining batch cost:
  - total remaining batch cost divided by total remaining stock.
  - It is not manually typed; it comes from inventory batches.
- If wrong, likely reasons:
  - old/imported batch data incorrect
  - stock drift between item master and batch totals
  - purchase history or batch costs missing/wrong
  - current stock zero or batch records inconsistent.
- To avoid the problem:
  - use purchase entry to create batches with correct cost
  - avoid manual stock changes without batch match
  - reconcile stock drift before go-live
  - keep Avg Cost dynamic from live batch data.

---

## 13. Settings Lookup Editor Plan

User approved implementing Settings lookup editor.

Scope:

- Product Categories
- Packing Sizes
- Cities / Areas
- Crop Seasons.

APIs:

- Keep `GET /api/lookups`.
- Add:
  - `POST /api/lookups/{type}` with `{ name }`
  - `PUT /api/lookups/{type}/{id}` with `{ name }`
  - `DELETE /api/lookups/{type}/{id}`.
- Supported types:
  - `packings`
  - `goods-types`
  - `cities`
  - `seasons`.
- Response includes:
  - id
  - name
  - usage_count.

Validation:

- name required
- trimmed
- max 100 chars
- duplicate names rejected case-insensitively within same list
- unknown type returns 404
- delete used lookup returns 422 with usage count.

Delete behavior:

- Delete unused only.
- Block delete when referenced by products, accounts, or invoices.
- No forced delete/cascade.

Settings UI:

- Replace decorative cards for lookup lists with real list editors.
- Editor supports:
  - add
  - rename
  - delete unused
  - refresh
  - loading
  - empty state
  - inline error.

Sale Bill seasons:

- Load from `/api/lookups`.
- Always include None.
- If draft has older season not in settings, show temporary selectable value so draft does not lose data.

Product Register:

- Use `/api/lookups` for Pack/Size and category dropdowns.
- Newly added values appear after refresh/reopen.

Later issue:

- Settings lookup update showed CSRF token mismatch.
- Accounting Accounts settings also showed CSRF token mismatch.
- This was part of ongoing frontend/API hardening and auth state troubleshooting.

---

## 14. Accounting Accounts / Net Sale Account

User asked: "what happened to net sale account?"

Context:

- Audit found posting can become one-sided if required GL counter accounts are missing.
- Settings needs Accounting Accounts section.
- Required accounts include:
  - Sales / Net Sale Account
  - Purchase Account
  - Cash Account
  - Bank Account.

Clarification:

- Sales / Net Sale account is the credit-side ledger used when posted sale bills create sale income.
- User noticed bank accounts can be more than one.
- Decision:
  - Bank accounts can indeed be multiple.
  - Settings default Bank Account is only the default ledger for bank receipts/payments, not the only bank account in the system.

Walk-in customer discussion:

- User asked what to write in code/name for walk-in customers.
- Direction:
  - Cash sale without party should not require an account.
  - It should show/post as `Cash Sale`.
  - If a dedicated walk-in account is desired, create it from Customers/Accounts.
- User later showed creating `Net S` / `Net Sale` but code already existed.
- User created/search showed a `C S` / `Cash Sale` account.
- Code changes for customer code editing were discussed.

---

## 15. Dashboard Plan

User asked to implement Dashboard screen plan.

Dashboard purpose:

- Daily shop control screen.
- Opens with today's live operational position.
- Shows only real API data.
- Owner-only profit/cost information collapsed/protected.

Key dashboard rules:

- Default range: Today.
- Quick switches:
  - Yesterday
  - This Month
  - FY
  - Custom.
- Daily cards:
  - sales amount/count
  - received cash/bank/wallet
  - unpaid/outstanding
  - purchases
  - supplier payments
  - low stock
  - expiry alerts
  - current season.
- Fix unpaid logic:
  - use `net_amount - received > 0`
  - not simply `payment_type = Credit`.
- Receivable/payable logic:
  - calculate from ledger balances and role flags
  - not fixed account-type names only.
- Action shortcuts:
  - New Sale
  - Purchase Entry
  - Sale Return
  - Purchase Return
  - Cash Book
  - Stock Alerts
  - Reports.
- Smart Alerts:
  - high-priority summary/top items only
  - full handling in Stock Alerts.
- Recent Bills:
  - latest posted/draft bills
  - status, party, amount, date, open action.
- Receivables Aging remains visible.
- Owner-only collapsed section:
  - actual profit
  - expected profit
  - margin
  - stock value
  - investor pending return
  - cash difference warnings.
- No fake fallback data.
- Failed API section shows clear error.

Later dashboard issue:

- Dashboard showed multiple "Server Error" panels after a database mismatch/reset.
- A verified backup restore into `alghani_erp` was approved.
- Password reset needed to be reapplied because the previous reset was applied to the wrong/mismatched DB.

---

## 16. Reports, PDFs, Ledgers

User asked:

- Make all reports viewable in PDF too.
- Same rules for reports and ledgers.
- Make PDF font bigger/easier to read.
- A4 view and font bigger.
- Remove overlap.
- Keep side margins.
- Compact invoice PDF layout.

Implemented/verified direction:

- Report PDFs were added/supported.
- Safe tests include "all report pdf exports are supported".
- Ledger/report PDF layout should follow:
  - readable font
  - A4 sizing
  - side margins
  - no overlap
  - tables aligned
  - no excessive tiny text.

Invoice PDF issues discussed:

- User showed invoice PDF where right side was cut/overlapped.
- Asked to make it more compact and leave margins on sides.
- Product table header alignment was wrong:
  - product name / discount / amount columns not aligned with data.
- Multiple iterations attempted.

---

## 17. Business Logic Docs And Workflow Rule Docs

User asked to create docs comparable to:

- `E:\production level try\DIRECTORY_STRUCTURE.md`
- `E:\production level try\SKILL.md`

Plan created:

- `docs\CURRENT_DIRECTORY_STRUCTURE.md`
- `docs\CURRENT_SKILL.md`.

User then asked:

- Make a business logic doc explaining everything.
- What are line item rules called when they auto-load/add next line?
- Roadmap for those rules.
- Note every rule like that in the whole ERP project.
- Confirm whether these rules are already in current workflow rules document.

Direction:

- These are business workflow rules, entry automation rules, line-item rules, autofill rules, and validation/posting rules.
- A current workflow rules document should list:
  - sale line auto-add
  - purchase line auto-add
  - line total recalculates rate
  - product selection autofill
  - unit conversion rules
  - party/supplier/account unique-match rules
  - cash/credit posting rules
  - draft recovery
  - posting confirmation
  - return caps
  - stock/batch rules
  - report display/rounding rules.

Docs created/mentioned in working tree:

- `docs\CURRENT_BUSINESS_LOGIC.md`
- `docs\CURRENT_DIRECTORY_STRUCTURE.md`
- `docs\CURRENT_SKILL.md`
- `docs\CURRENT_WORKFLOW_RULES.md`.

---

## 18. Audit Work

There were multiple audit passes, corrections, and reconciliations.

### Early Audit Findings

Initial audit found major categories:

- Debug/local env risks.
- Login throttle/CSRF/health exposure.
- Public uploads/prototype exposure.
- APP_KEY/secrets concerns.
- Stock return/edit bugs.
- RestoreStock batch validation bug.
- Sale return race.
- COGS return issue.
- Document number races.
- JV validation concerns.
- Zero foreign keys.
- Missing unique document numbers.
- Backup path and restore issues.
- HTTPS/cookie issues.
- Money as float.
- Reports issues.
- CSV formula injection.
- No password change endpoint.
- Test coverage gaps.
- Frontend monolith.

### Corrections

Some findings were corrected after direct code verification:

- JV critical finding downgraded:
  - controller validates positive amount, different DR/CR, existing accounts.
  - remaining issue is service defense-in-depth and tax_amount behavior.
- Mass assignment finding removed:
  - models have explicit fillables.
- APP_KEY not considered leaked unless history shows it.
- SQLite fallback not a current live issue.
- Vite fallback is hardening footgun, not current failure if builds are run.
- Trial balance date filtering was later verified/corrected.

### Audit Closure Plan

User asked to implement full audit closure plan.

Priority order:

1. Security perimeter.
2. Stock/accounting invariants.
3. Schema/reports/backups.
4. Medium/low cleanup.

Security tasks:

- production env/debug/log config
- force HTTPS
- secure cookies
- auth `/health`
- login throttling
- CSRF on API
- move public uploads private
- password change endpoint
- dedicated MySQL app user
- APP_KEY rotation optional unless evidence of leak.

Backup tasks:

- restrict backup destination to Google Drive folder
- encrypt backups
- verify restore into test DB
- sign/validate backups
- protect pre_restore backups.

Stock/invoice tasks:

- block editing posted sales with returns
- fix restoreStock item/batch locking
- invoice batch allocation records
- sale return COGS/reporting
- sale-return locking
- validate sale return rate
- cap purchase returns
- purchase return settlement ledger side.

Numbering/schema tasks:

- locked sequence table
- unique constraints after duplicate scan
- foreign keys after orphan scan
- indexes
- timestamps/soft deletes/audit metadata.

Reports/money tasks:

- trial balance date filtering
- balance sheet opening-only accounts/retained earnings
- CSV formula injection
- dashboard chart N+1
- decimal/money arithmetic as later phase.

### Reconciled Current Audit

Later audit reconciled current dirty working tree and narrowed live findings:

Top live findings included:

- One-sided ledger if GL counter accounts unset.
- FIFO sale returns not using actual `invoice_item_batches`.
- Stock adjustments could over-reduce/clamp only batch.
- Invoice PDFs hard-coded previous balance as DR/abs.
- Restore verification too weak.
- Update script not stopping on failed native commands.
- `.env` exposure risk if repo served under htdocs without root deny.
- Fiscal-year inconsistency.
- Partner profit split issues.
- Frontend number sanitizer decimal handling.
- Cash/bank book filters/opening balances.
- Purchase order item FK mismatch.
- Timezone mismatch.

Many older findings became stale because fixes had landed:

- production/debug false
- login throttle
- CSRF enabled
- `/health` auth
- setup race fixed
- password change endpoint
- CSV formula escaping
- sequence service
- encrypted backups
- split frontend files.

---

## 19. Database Restore, Migration, Stock Drift

There was a mismatched DB issue after restore/password work.

Important points:

- Dashboard showed server errors.
- User approved restoring verified backup into `alghani_erp`.
- Restore would replace current mismatched database.
- Owner password reset had to be applied after restore because previous reset was applied to wrong/mismatched DB.
- Migrations were run after restore.
- Pending migrations added columns such as account role flags (`can_sell_to`, `can_buy_from`) and other hardening.
- Browser smoke later worked.

Stock drift warning:

- Some item master `current_stock` did not match summed batch stock.
- This needs reconciliation before final shop go-live.
- User approved doing both:
  - stock drift handling
  - temporary login/browser smoke credentials setup.

---

## 20. Frontend Split And Cleanup

User repeatedly asked to separate code for every screen into separate file.

Plan:

1. Split Sale Bill out of `views.jsx`.
2. Add stronger Sale Bill browser workflow checks.
3. Split Purchase Entry out of `views.jsx`.
4. Create/switch dedicated MySQL app user.

Implementation direction:

- Move `SalesInvoice` to `public/app/sales.jsx`.
- Keep `window.SalesInvoice = SalesInvoice` compatibility.
- Move `PurchaseOrderWorkflow` to `public/app/purchases.jsx`.
- Keep `window.PurchaseOrderWorkflow = PurchaseOrderWorkflow`.
- Update:
  - Vite bridge source list
  - Blade fallback order.
- Do not redesign during structural split.

Cleanup engineering request:

- User asked for ruthless but careful cleanup.
- Scope included:
  - public app JSX
  - Blade views
  - controllers
  - services
  - models
  - commands
  - routes
  - migrations
  - scripts
  - tests
  - config/build files.
- Rules:
  - prove unused before delete
  - do not delete ugly-but-used code
  - preserve public behavior/schema/audit/backup safety
  - do not remove migrations
  - no feature work
  - small reviewable changes.

Safe-delete evidence found:

- `views.jsx` and `views2.jsx` were not in Vite source list or Blade fallback.
- Live references were historical docs/tests checking they are not loaded.
- `welcome.blade.php` had no route/controller reference.
- `Tests\Unit\ExampleTest.php` was default assertTrue placeholder.

User asked why Laravel did not route to `welcome.blade.php`.

Explanation:

- Laravel only renders a Blade file when a route/controller returns it.
- The SPA route returns the app shell, not `welcome`.
- `welcome.blade.php` was the default Laravel starter view and not used by current routes.

---

## 21. Product/Account Forms As Windows

User asked:

- Worker, customer, supplier forms should open in new window-like modal, not new browser tab.
- Vertical and centered like old Access references.

Direction:

- Use in-app modal windows for add/edit forms.
- Apply to:
  - customers
  - suppliers
  - workers
  - product register/add product
  - possibly account forms.
- Modal style should be:
  - vertical
  - centered
  - compact
  - form-like
  - Access-inspired.

Worker Khata issue:

- User showed `Add Worker` button not working.
- It was part of modal/form wiring work.

---

## 22. Product Register Table Dynamic Width And Decimals

User repeatedly showed Product Register table screenshots.

Requested:

- Everything should take space according to its size, not equally.
- Pills should fit.
- Category and supplier pills should not truncate when there is room.
- Use available space better.
- Apply same setting across all ERP.
- Hide excessive decimals from frontend while keeping backend decimals.

Implementation direction:

- Introduce or use smart table width helpers.
- Apply dynamic/content-based table columns across screens.
- Format display numbers:
  - whole numbers where clean
  - money concise
  - backend decimals retained.

---

## 23. Reports And Ledger Buttons

User reported a button not working on Worker Khata and also asked:

- All reports should be viewable in PDF.
- Same rules for reports and ledgers.
- Add Print/PDF/CSV controls consistently where relevant.

Cash Book and Bank Book:

- Print button was added alongside PDF/CSV.
- Browser smoke later verified:
  - Cash Book buttons: Print, PDF, CSV, This Month, Last Month, FY, Custom.
  - Bank Book buttons: Print, PDF, CSV, This Month, Last Month, FY, Custom.

---

## 24. Docker Discussion

User asked:

- What is Docker?
- Can one-click setup be done by or with Docker?

Explanation direction:

- Docker packages an app and its services into containers.
- It can make setup more consistent.
- It could run PHP/Laravel, MySQL, web server, and maybe queue/services.
- For this shop:
  - Docker can help one-click setup for developers or controlled deployments.
  - XAMPP is currently simpler for this Windows shop workflow.
  - Docker Desktop adds another dependency and learning curve.
  - Printing, local files, Google Drive, and Windows startup integration need careful handling.

Decision:

- Docker is possible later but not the immediate active direction.
- Current direction remains XAMPP one-click shortcut.

---

## 25. Browser Testing Issue

User asked for browser testing.

Issue found:

- In-app Browser Use automation failed because Codex app-server path was missing.
- Error: failed to start codex app-server / system cannot find path specified.

Resolution/workaround:

- Use project browser smoke script:
  - `scripts\Test-FrontendSmoke.ps1`
- This script starts Chrome/Edge with DevTools and checks the app.
- It was used successfully to verify screens and workflows.

---

## 26. Repeated Short Messages And What They Meant

The thread included many short messages. They are recorded here as signals:

- "continue", "countinue", "countnue", "countinue where you leftoff":
  - Continue implementation/planning from the previous active task.
- "next", repeated many times:
  - Move to the next screen in the screen-by-screen UI/workflow planning list.
- "start":
  - Begin implementing the provided plan.
- "do it":
  - Proceed with the proposed fix or action.
- "approved":
  - Approval for a controlled action, including browser workflow testing and later backup restore.
- "yes":
  - Confirmation on a preceding question or prompt.
- "not working", "still not working", "jv not working":
  - Current screen/feature bug reports requiring direct debugging.
- "leave this topic":
  - Stop discussing compression/transfer and return to ERP work.
- "go for it":
  - Proceed with recommended action.

---

## 27. Current Known Implemented/Verified Items

Verified in later tests and smoke:

- Vite production frontend build works.
- Safe test suite passed: 91 tests, 728 assertions.
- Frontend smoke checked 20 screens.
- JV typing bug fixed and browser workflow smoke passed.
- Sale Bill workflow smoke checks passed:
  - navigation
  - header/party structure
  - product row controls
  - amount recalculates rate
  - unit dropdown disables Carton when conversion missing.
- Purchase Entry workflow controls passed smoke.
- Sales Return and Purchase Return layout smoke checks passed.
- Product Register controls passed smoke.
- Batch Tracking, Stock Alerts, Stock Adjustments controls passed smoke.
- Cash Book and Bank Book controls passed smoke.
- Reports controls passed smoke.
- Settings lookup editor controls passed smoke.
- Product add/edit unit form smoke passed.
- Backend tests cover many business rules including:
  - cash/credit sale behavior
  - sale returns
  - purchase returns
  - JV balanced posting
  - partner profit split
  - report CSV/PDF
  - backup path safety
  - root htaccess
  - audit closure items
  - FIFO batch allocations.

---

## 28. Current Open Items / Remaining Work

Still open or requiring care:

- Full screen-by-screen frontend/backend audit requested by the user.
- Continue applying dynamic table widths across all ERP screens.
- Continue hiding frontend decimal noise while preserving backend decimals.
- Physical print verification for invoice/report PDFs.
- Stock drift reconciliation before final shop go-live.
- Confirm fiscal year convention once and keep it consistent everywhere.
- Confirm all GL default accounts are configured:
  - Sales / Net Sale
  - Purchase
  - Cash
  - default bank.
- Clarify multiple bank account UX:
  - default bank in Settings vs selecting specific bank in payment split.
- Further test settings CSRF mismatch if it still appears in live browser.
- Decide whether to copy this recap into `C:\xampp\htdocs\alghani\docs`.
- Commit or otherwise preserve the large dirty working tree intentionally.

---

## 29. Important File/Path References

Project:

- `C:\xampp\htdocs\alghani`

Frontend:

- `C:\xampp\htdocs\alghani\public\app`
- `C:\xampp\htdocs\alghani\public\app\sales.jsx`
- `C:\xampp\htdocs\alghani\public\app\purchases.jsx`
- `C:\xampp\htdocs\alghani\public\app\vouchers.jsx`
- `C:\xampp\htdocs\alghani\public\app\inventory.jsx`
- `C:\xampp\htdocs\alghani\public\app\settings.jsx`
- `C:\xampp\htdocs\alghani\resources\js\generated\alghani-erp.jsx`

Views/PDF:

- `C:\xampp\htdocs\alghani\resources\views\app.blade.php`
- `C:\xampp\htdocs\alghani\resources\views\pdf`

Docs:

- `C:\xampp\htdocs\alghani\docs\CURRENT_DIRECTORY_STRUCTURE.md`
- `C:\xampp\htdocs\alghani\docs\CURRENT_SKILL.md`
- `C:\xampp\htdocs\alghani\docs\CURRENT_BUSINESS_LOGIC.md`
- `C:\xampp\htdocs\alghani\docs\CURRENT_WORKFLOW_RULES.md`

Scripts:

- `C:\xampp\htdocs\alghani\scripts\Start-AlGhaniERP.ps1`
- `C:\xampp\htdocs\alghani\scripts\Create-DesktopShortcut.ps1`
- `C:\xampp\htdocs\alghani\scripts\Test-FrontendSmoke.ps1`
- `C:\xampp\htdocs\alghani\scripts\Run-SafeTests.ps1`
- `C:\xampp\htdocs\alghani\scripts\Install-XamppVHostHttps.ps1`
- `C:\xampp\htdocs\alghani\scripts\build-frontend-entry.mjs`

Current recap document:

- `C:\Users\SMART\Documents\Codex\2026-04-26\i-was-talking-to-you-on\AL_GHANI_FULL_THREAD_RECAP_CURRENT.md`

---

## 30. Best Next Step

Recommended next step from the current state:

1. Copy this recap into the project docs folder if desired.
2. Run a focused full screen audit as requested:
   - frontend rendered behavior
   - backend APIs used by each screen
   - posting/data risks per screen
   - missing tests per screen.
3. Then continue with open UI consistency work:
   - dynamic table widths across all screens
   - decimal display cleanup
   - modal form consistency
   - PDF print layout verification.
