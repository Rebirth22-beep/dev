# 15 - Business Logic Detailed Rules

This document tells the AI how Al-Ghani ERP business operations should behave.

Business logic belongs in backend services. React pages must not contain business rules.

## 1. Universal Business Rules

- Every important workflow must be auditable.
- Draft records can be edited.
- Posted records cannot be silently edited.
- Corrections use reversal, return, adjustment, or new journal entries.
- Money is stored as integer paisas.
- Stock changes only through stock movements.
- Journal entries must balance.
- Fiscal year rules must be respected.
- User permissions must be checked on the backend.

## 2. Record Status Model

Common statuses:

- `draft`
- `posted`
- `cancelled`
- `voided` where needed later
- `approved` where approvals are enabled later
- `rejected` where approvals are enabled later

Rules:

- Draft means editable.
- Posted means financially and operationally active.
- Cancelled means reversed with history kept.
- Approved/rejected are enterprise workflow states.

## 3. Sales Invoice Rules

Draft sale:

- Customer is required.
- Invoice date is required.
- At least one product line is required.
- Quantity must be positive.
- Unit price must be zero or positive.
- Tax can be zero when tax is disabled.
- Discount cannot make line total negative.

Post sale:

- User must have post permission.
- Fiscal year must be open.
- Stock must be available.
- Totals must be recalculated on backend.
- Stock movement is created for every line.
- Journal entry is created.
- Audit log is written.

Cash sale journal pattern:

- Debit cash
- Credit sales revenue
- Credit tax payable if tax exists

Credit sale journal pattern:

- Debit customer receivable
- Credit sales revenue
- Credit tax payable if tax exists

Cancel sale:

- User must have cancel permission.
- Create reversal stock movements.
- Create reversal journal entry.
- Mark invoice cancelled.
- Keep original invoice visible for audit.

## 4. Purchase Entry Rules

Draft purchase:

- Supplier is required.
- Purchase date is required.
- At least one product line is required.
- Quantity must be positive.
- Unit cost must be zero or positive.
- Batch number is required when batch tracking is enabled.

Post purchase:

- User must have post permission.
- Fiscal year must be open.
- Product batches are created or increased.
- Stock movement is created for every line.
- Journal entry is created.
- Audit log is written.

Cash purchase journal pattern:

- Debit inventory or purchase account
- Debit tax receivable/input tax if configured
- Credit cash

Credit purchase journal pattern:

- Debit inventory or purchase account
- Debit tax receivable/input tax if configured
- Credit supplier payable

## 5. Sales Return Rules

Sales return:

- Original sale reference is preferred.
- Customer is required.
- Return date is required.
- Returned quantity cannot exceed sold quantity minus previous returns.
- Return increases stock.
- Return creates journal reversal impact.
- Audit log is written.

If original invoice is missing:

- Admin or accountant permission is required.
- Return reason is required.
- Backend must still create stock and journal records.

## 6. Purchase Return Rules

Purchase return:

- Original purchase reference is preferred.
- Supplier is required.
- Return date is required.
- Returned quantity cannot exceed available batch stock.
- Return decreases stock.
- Return creates journal reversal impact.
- Audit log is written.

## 7. Product and Batch Rules

Product:

- Product name is required.
- SKU should be unique when provided.
- Base unit is required (the smallest sellable unit).
- `units_per_carton` is optional but recommended for products sold in cartons or packs.
- Default sale price is optional but recommended.
- Low stock threshold is optional but recommended.
- Product can be deactivated instead of deleted.

Batch:

- Batch belongs to product.
- Internal batch number is required when batch tracking is enabled.
- Supplier batch number is captured at purchase receiving when provided by the supplier; it is stored alongside the internal batch number for traceability.
- Expiry date is optional unless the business enables expiry control.
- Current quantity is calculated from stock movement totals in base units.
- Batch unit cost is captured at purchase posting and is used for FIFO costing.
- FIFO is the default batch consumption order for sales and stock issues.
- Manual batch selection on a sale line is allowed only when the user has the batch-override permission, and every override writes an audit log row.

## 8. Stock Movement Rules

Stock movements are append-only.

Stock balances and stock movement quantities are always stored in the product's base unit. Cartons or packs are display-only conversions calculated from the `units_per_carton` snapshot recorded on the source sale or purchase line. Selling loose units from an opened carton is allowed because storage is in base units, not in cartons.

Allowed movement sources:

- Sale invoice
- Purchase entry
- Sales return
- Purchase return
- Stock adjustment
- Opening stock
- Future warehouse transfer

Rules:

- Do not edit stock movements after creation.
- Correct mistakes with a new adjustment or reversal.
- R1 blocks negative stock.
- Every stock movement stores source type and source id.

## 9. Stock Adjustment Rules

Adjustment:

- Product is required.
- Batch is required when batch tracking is enabled.
- Quantity change is required.
- Reason is required.
- User must have adjustment permission.

Posting:

- Increase creates adjustment-in movement.
- Decrease creates adjustment-out movement.
- Decrease cannot make stock negative.
- Audit log is written.

## 10. Party Rules

Party is the shared concept for:

- Customer
- Supplier
- Partner

Rules:

- Party name is required.
- Opening balance stores amount in paisas.
- Opening balance type is debit or credit.
- Ledger must show opening, movements, and closing.
- Party cannot be hard deleted if transactions exist.

## 11. Customer Ledger Rules

Customer ledger includes:

- Opening balance
- Credit sales
- Cash receipts
- Sales returns
- Manual journal entries
- Closing balance

Rows show:

- Date
- Source
- Description
- Debit
- Credit
- Running balance

## 12. Supplier Ledger Rules

Supplier ledger includes:

- Opening balance
- Credit purchases
- Supplier payments
- Purchase returns
- Manual journal entries
- Closing balance

## 13. Worker Khata Rules

Worker types:

- Daily wage
- Monthly salary

Daily wage:

- Attendance date is required.
- Status is present, absent, half-day, or custom later.
- Daily wage amount comes from worker profile unless overridden with permission.

Monthly salary:

- Month is required.
- Salary amount comes from worker profile unless overridden with permission.
- Payments reduce payable balance.

Rules:

- Worker payment writes audit log.
- Worker reports support date/month filters.

## 14. Partner Rules

R1:

- Partner master record.
- Partner ledger.
- Manual journal entries.

Future:

- Capital contributions.
- Drawings.
- Profit sharing.
- Partner settlement.

Partner flexibility:

- Partners can be added or removed at any time during a fiscal year. There is no forced monthly or quarterly closing event tied to partner changes.
- When profit sharing is enabled, the sum of all active partner profit-share percentages must equal exactly 100.
- Investments, withdrawals, and profit-share allocations are recorded as journal entries against the partner's ledger and are auditable.

## 15. Tax Rules

Tax module can be enabled or disabled.

If disabled:

- Tax fields show zero.
- Tax inputs are hidden or read-only.

If enabled:

- Tax rate can be defaulted from settings.
- Invoice and purchase lines calculate tax.
- Backend recalculates tax before posting.
- Tax accounts are used in journals.

Al-Ghani tax mode (settings-driven):

- Customer invoice tax can be disabled independently of supplier tax. Customer-side fields then hide, but tax accounting on the supplier side remains available.
- Supplier payments support an optional `tax_deducted_paisas` field with a required reason when used. The deduction posts to a tax-deducted account configured in settings.
- NTN and STRN are optional company settings. When present they appear on print templates and exports; when absent the templates omit those lines without breaking layout.
- Switching tax mode does not retroactively change posted invoices. History always reflects the tax mode in force at posting time.

## 16. Discount Rules

Discount types:

- Line discount
- Invoice-level discount

Rules:

- Discount cannot make total negative.
- Backend recalculates totals.
- Discount must be visible in print and reports.

## 17. Fiscal Year Rules

- Every posted transaction belongs to a fiscal year.
- Only one fiscal year is active by default.
- Closed fiscal years block posting.
- Admin can reopen only through a logged action.

## 18. Import Rules

Imports should use this flow:

```text
Upload -> validate -> preview -> confirm -> queue job -> import -> report failed rows
```

Rules:

- Never import directly without preview for important records.
- Failed rows must be downloadable.
- Audit log is required.

## 19. Export Rules

Exports:

- Use the same filters shown on screen.
- Small exports can run immediately.
- Large exports run in queue.
- Export history is logged.

## 20. Business Logic Acceptance Checklist

- Every write workflow has a service method.
- Every posted workflow uses a transaction.
- Every stock change has a stock movement.
- Every financial posting has a balanced journal.
- Every important action has an audit log.
- Every permission-sensitive action has a policy.
- Every rule is tested at backend level.

## 21. Production Business Invariants

These rules must never be broken in production.

- A posted document cannot be edited in a way that changes history.
- Corrections happen through cancel, return, reversal, adjustment, or a new approved document.
- Stock cannot go negative unless an explicit company setting allows it and the audit log records why.
- A journal entry must always balance before it is saved as posted.
- Sale, purchase, return, stock, payment, and ledger effects must happen in the same transaction as the posting action.
- Duplicate clicks, browser refreshes, and retried requests must not create duplicate posted documents.
- Fiscal-year closure must block new posting into that year.
- Tax totals must be recalculated on the backend before posting.
- UI estimates are helpful only; backend calculations are authoritative.
- Every risky action must have a clear error message that a shop operator can understand.
- Handler summaries must explain business-rule changes with examples, not only technical terms.

## 22. Packaging and Unit Conversion Rules

Al-Ghani products are often bought in cartons but sold as loose units, full cartons, or both.

- The product master defines the base unit and an optional `units_per_carton` value.
- Stock balances, stock movements, and batch quantities are stored only in base units.
- Sale and purchase line entry supports a unit/carton selector. The backend converts the chosen quantity into base units before saving the line.
- Each sale and purchase line stores a `units_per_carton_snapshot` taken at the moment of posting. Old documents must continue to show the carton breakdown that was true when the line was created, even if the product master is later updated.
- Reports and prints can display both base-unit totals and carton-equivalent totals based on the line snapshot.
- Selling a partial carton is allowed because storage is in base units. The UI must make the partial conversion clear at line entry and on print.

## 23. Pricing and Profit Rules

Pricing visibility and profit visibility are governed separately.

- The product master stores a default sale price.
- Per-customer pricing history stores the last price charged for each (customer, product) pair. The product picker on a sale invoice surfaces this last price as a suggestion alongside the default sale price.
- Average cost is computed from posted purchase lines and is used when the profit method setting is `Average`.
- FIFO batch cost is computed from the next available batch in cost-history order and is used when the profit method setting is `FIFO`.
- The active profit method (`FIFO` or `Average`) is captured on each posted sale line as a snapshot. Past invoices keep the costing method that was active at posting time.
- Profit must never appear on a customer-facing invoice, print, PDF, or WhatsApp message.
- Profit is shown only inside permission-protected reports such as per-item profit and product-wise sales.
- Frontend price suggestions are advisory. The backend recalculates totals before posting using the line's actual unit price and quantity.

## 24. Payment Allocation Rules

Payments may be linked to a specific invoice or applied to the party's overall account balance.

- A payment record stores party, amount, method (cash, bank, etc.), date, and optional notes.
- A payment can have zero, one, or many `payment_allocations` rows linking it to specific sale invoices or supplier purchase entries.
- The sum of allocation amounts on a payment cannot exceed the payment amount.
- When the user does not allocate a payment to invoices, the payment applies to the running party balance and reduces the oldest open document by default in reports.
- Overpayment becomes account credit on the party ledger and remains visible until allocated against a future invoice or refunded.
- Editing or deleting an allocation is permission-restricted and writes an audit log.
- A posted payment cannot be silently changed. Corrections use cancellation followed by a new payment, or a manual journal entry with a clear reason.

## 25. WhatsApp Messaging Rules

WhatsApp messaging is a settings-driven message generation feature, not a posting workflow.

- Message templates are stored in settings. Allowed placeholders include customer name, invoice number, total, balance due, company name, company phone, and a print link where applicable.
- A "Generate WhatsApp message" action on a posted invoice or invoice list builds the message text from the active template and the invoice data, then opens the operator's WhatsApp client with the prefilled text. The actual send happens outside the ERP transaction.
- The action records a `whatsapp_message_log` row with template id, generated text snapshot, user, timestamp, and target party.
- Generating a message must never modify the underlying invoice, payment, or stock records.
- Reminder messages on the invoice list use the same template engine and the same audit log.
- Profit, cost, margin, and any internal-only fields must not appear in any template placeholder.

## 26. Legacy Access Import Rules

Some Al-Ghani data lives in legacy Microsoft Access files (`.accdb`, `.mdb`).

- Import must always run as preview, then validate, then queue, then commit. Direct one-step import is not allowed.
- The preview step parses the source file, shows the row count per target entity, and lists detected issues such as missing required fields, duplicate keys, or unknown product references.
- The validate step checks parties, products, fiscal year, and tax assumptions against the current ERP and flags rows that would fail posting.
- The commit step is queued and writes audit logs for each batch. Failed rows are downloadable and never block successful rows from importing.
- Imported sale invoices, purchase entries, payments, and balances must respect the active fiscal year and tax mode. They cannot bypass posting rules.
- Restoring a legacy database in place of current ERP data is forbidden. The import only creates new ERP records.

## 27. Sales Invoice Detail Rules

The sales invoice form must support the daily flow of an Al-Ghani shop.

- A `Cash Sale` button toggles the invoice between credit and cash mode. Cash mode hides the customer balance footer and posts to the cash account on save.
- When a customer is selected for a credit sale, the form shows the customer's previous balance, the current bill amount, the amount paid today, and the remaining balance.
- An optional `Bill Book No` field is available for businesses that maintain manual bill books in parallel.
- The product picker shows current stock, available batches with expiry, default sale price, and the last price charged to this customer for this product.
- Each line supports a unit/carton selector, line discount in paisas, and the line subtotal in paisas.
- The footer supports a bill-level discount in paisas applied after line totals.
- After posting, the user is offered four actions: Print A4, Print A5, Generate WhatsApp message, or Close. The default print size comes from settings.
- The invoice list includes a "Send WhatsApp reminder" action for any posted invoice with an open balance.

## 28. Purchase Receiving Detail Rules

Purchase receiving must capture supplier-side traceability.

- The supplier invoice number is captured on the purchase entry header. It is searchable from the supplier ledger and from the purchase report.
- Supplier batch numbers and expiry dates are captured at the line level and copied onto the resulting `product_batches` row.
- Each line supports cartons, units, and an actual unit cost in paisas. The backend stores the line in base units and snapshots `units_per_carton`.
- Optional vehicle number and driver name fields are available on the header for businesses that track delivery details.
- Partial shipment is supported. A purchase order can be received in multiple linked entries, each marked as a partial shipment of a parent purchase order, and stock is incremented per receipt.
- Purchase entries cannot be silently re-posted. Corrections use purchase return or stock adjustment with reason.
