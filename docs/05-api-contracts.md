# 05 - API Contracts

The backend exposes a Laravel REST API under `/api/v1`.

## 1. API Rules

- All API responses use standard envelopes.
- All write requests use Form Requests.
- All protected endpoints require Sanctum auth.
- All restricted endpoints use Policies.
- Lists use consistent pagination, search, filtering, and sorting.
- API field names use snake_case.
- Frontend service methods can convert to camelCase only if a shared mapping strategy is chosen later.

## 2. Response Envelopes

Success:

```json
{
  "success": true,
  "data": {},
  "message": "Action completed.",
  "meta": {}
}
```

Error:

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {}
}
```

Paginated response:

```json
{
  "success": true,
  "data": [],
  "message": "Records loaded.",
  "meta": {
    "current_page": 1,
    "per_page": 25,
    "total": 100,
    "last_page": 4
  }
}
```

## 3. Standard Status Codes

| Status | Use |
| --- | --- |
| 200 | Successful read or update |
| 201 | Successful create |
| 204 | Successful delete with no content |
| 400 | Bad request |
| 401 | Missing or invalid auth |
| 403 | Forbidden by policy |
| 404 | Record not found |
| 409 | Business conflict such as already posted |
| 422 | Validation failed |
| 500 | Unexpected server error |

## 4. Common Query Parameters

| Parameter | Purpose |
| --- | --- |
| `page` | Page number |
| `per_page` | Records per page |
| `search` | Text search |
| `sort` | Sort column |
| `direction` | `asc` or `desc` |
| `from_date` | Start date |
| `to_date` | End date |
| `status` | Draft, posted, cancelled, active, inactive |
| `party_id` | Customer, supplier, or partner party |
| `customer_id` | Customer-specific filter |
| `supplier_id` | Supplier-specific filter |
| `product_id` | Product-specific filter |
| `fiscal_year_id` | Fiscal-year filter |

## 5. Auth Endpoints

```text
POST   /api/v1/auth/login
POST   /api/v1/auth/logout
GET    /api/v1/auth/me
```

Login response includes:

- User
- Role
- Permissions
- Token
- Company settings needed at startup

## 6. Dashboard Endpoints

```text
GET /api/v1/dashboard
```

Returns:

- Sales totals
- Purchase totals
- Receivables
- Payables
- Stock alerts
- Recent bills
- Basic chart data from backend aggregation

## 7. Trading Endpoints

Sales invoices:

```text
GET    /api/v1/sale-invoices
POST   /api/v1/sale-invoices
GET    /api/v1/sale-invoices/{saleInvoice}
PUT    /api/v1/sale-invoices/{saleInvoice}
POST   /api/v1/sale-invoices/{saleInvoice}/post
POST   /api/v1/sale-invoices/{saleInvoice}/cancel
GET    /api/v1/sale-invoices/{saleInvoice}/print
POST   /api/v1/sale-invoices/{saleInvoice}/whatsapp-message
```

Sale invoice payload rules:

- Cash sale can omit customer only when payment mode is cash and settings allow cash-walk-in sales.
- Credit sale requires a party/customer.
- `bill_book_number` is optional and stored as a manual reference separate from the generated invoice number.
- Lines can send carton/unit entry fields, but backend converts and stores base-unit quantities.
- Product lookup responses may include current stock, batch/expiry hints, default sale price, and last party price where the user has permission.
- WhatsApp message generation returns generated text and log id. It never posts, edits, pays, or cancels the invoice.

Purchase entries:

```text
GET    /api/v1/purchase-entries
POST   /api/v1/purchase-entries
GET    /api/v1/purchase-entries/{purchaseEntry}
PUT    /api/v1/purchase-entries/{purchaseEntry}
POST   /api/v1/purchase-entries/{purchaseEntry}/post
POST   /api/v1/purchase-entries/{purchaseEntry}/cancel
GET    /api/v1/purchase-entries/{purchaseEntry}/print
```

Purchase payload rules:

- `supplier_invoice_number` is searchable from supplier ledger and purchase reports.
- `supplier_invoice_short_reference` is optional, but posting can return a warning when business settings require attention.
- Line payloads can include supplier batch number, expiry, carton/unit entry, expected sale price, MRP/FRP, and commission.
- Backend creates or updates product batches from posted purchase lines.
- Partial shipment fields are accepted only where the related module/setting is enabled.

Returns:

```text
GET    /api/v1/sales-returns
POST   /api/v1/sales-returns
GET    /api/v1/sales-returns/{salesReturn}
POST   /api/v1/sales-returns/{salesReturn}/post

GET    /api/v1/purchase-returns
POST   /api/v1/purchase-returns
GET    /api/v1/purchase-returns/{purchaseReturn}
POST   /api/v1/purchase-returns/{purchaseReturn}/post
```

## 8. Party Endpoints

```text
GET    /api/v1/customers
POST   /api/v1/customers
GET    /api/v1/customers/{customer}
PUT    /api/v1/customers/{customer}
DELETE /api/v1/customers/{customer}
GET    /api/v1/customers/{customer}/ledger

GET    /api/v1/suppliers
POST   /api/v1/suppliers
GET    /api/v1/suppliers/{supplier}
PUT    /api/v1/suppliers/{supplier}
DELETE /api/v1/suppliers/{supplier}
GET    /api/v1/suppliers/{supplier}/ledger

GET    /api/v1/partners
POST   /api/v1/partners
GET    /api/v1/partners/{partner}
PUT    /api/v1/partners/{partner}
DELETE /api/v1/partners/{partner}
GET    /api/v1/partners/{partner}/ledger

GET    /api/v1/party-ledger
GET    /api/v1/party-lookup
GET    /api/v1/party-product-prices
```

## 9. Worker Endpoints

```text
GET    /api/v1/workers
POST   /api/v1/workers
GET    /api/v1/workers/{worker}
PUT    /api/v1/workers/{worker}
DELETE /api/v1/workers/{worker}
POST   /api/v1/workers/{worker}/attendance
POST   /api/v1/workers/{worker}/salary
GET    /api/v1/workers/{worker}/ledger
```

## 10. Stock Endpoints

```text
GET    /api/v1/products
POST   /api/v1/products
GET    /api/v1/products/{product}
PUT    /api/v1/products/{product}
DELETE /api/v1/products/{product}
GET    /api/v1/product-lookup

GET    /api/v1/batches
GET    /api/v1/products/{product}/batches

GET    /api/v1/stock-alerts
PUT    /api/v1/stock-alerts/{stockAlert}

GET    /api/v1/stock-adjustments
POST   /api/v1/stock-adjustments
GET    /api/v1/stock-adjustments/{stockAdjustment}
POST   /api/v1/stock-adjustments/{stockAdjustment}/post
```

## 11. Account Endpoints

```text
GET /api/v1/accounts/general-ledger
GET /api/v1/accounts/trial-balance
GET /api/v1/accounts/profit-loss
GET /api/v1/accounts/balance-sheet
GET /api/v1/accounts/cash-flow
GET /api/v1/accounts/chart-of-accounts
```

Payments:

```text
GET    /api/v1/payments
POST   /api/v1/payments
GET    /api/v1/payments/{payment}
POST   /api/v1/payments/{payment}/post
POST   /api/v1/payments/{payment}/cancel
PUT    /api/v1/payments/{payment}/allocations
```

Payment endpoint rules:

- Payment amounts are paisas.
- Allocations can target sale invoices, purchase entries, or future payable/receivable documents.
- Allocation totals cannot exceed payment amount.
- Overpayment remains on the party ledger as credit.
- Supplier payment tax deduction requires a reason and configured tax account.

## 12. Report Endpoints

```text
GET  /api/v1/reports/catalog
GET  /api/v1/reports/sales
GET  /api/v1/reports/purchases
GET  /api/v1/reports/stock
GET  /api/v1/reports/parties
GET  /api/v1/reports/workers
GET  /api/v1/reports/financial
POST /api/v1/reports/export
GET  /api/v1/reports/exports/{exportJob}
GET  /api/v1/reports/{report}/visuals
GET  /api/v1/reports/{report}/drilldown
```

Large exports should run as background jobs.

Report endpoint rules:

- Catalog response only includes reports the current user can access.
- Every report accepts documented filters.
- Visible report filters and export filters must match.
- Backend returns summary totals and row totals.
- Frontend must not recalculate financial truth.
- Export requests include `report_id`, `format`, and `filters`.
- Export jobs expose status, download URL when complete, and failure reason when failed.
- Visual endpoints use the same filters and permissions as the matching report endpoint.
- Visual responses return backend-owned summary cards and chart series.
- Drilldown responses return the exact report context used by the chart point or segment.

## 13. Analytics Endpoints

```text
GET /api/v1/analytics/dashboard
GET /api/v1/analytics/sales
GET /api/v1/analytics/purchases
GET /api/v1/analytics/stock
GET /api/v1/analytics/parties
GET /api/v1/analytics/workers
GET /api/v1/analytics/financial
```

Analytics endpoint rules:

- R1 may implement only `/analytics/dashboard` and `/reports/{report}/visuals`.
- Later endpoints are added as reports become advanced analytics pages.
- Financial analytics require `reports.financial`.
- Money values use paisas.
- Frontend formats rupees only at the display edge.
- Large analytics responses should be cached or queued.

## 14. Settings Endpoints

```text
GET    /api/v1/users
POST   /api/v1/users
GET    /api/v1/users/{user}
PUT    /api/v1/users/{user}
DELETE /api/v1/users/{user}

GET    /api/v1/roles
GET    /api/v1/permissions
PUT    /api/v1/roles/{role}/permissions

GET    /api/v1/settings
PUT    /api/v1/settings/company
PUT    /api/v1/settings/fiscal-year
PUT    /api/v1/settings/tax
PUT    /api/v1/settings/modules
```

## 15. Business Error Messages

Use clear English messages:

- `Insufficient stock for selected product batch.`
- `Posted invoices cannot be edited.`
- `Return quantity cannot exceed original quantity.`
- `Journal entry is not balanced.`
- `You do not have permission to perform this action.`
- `Fiscal year is closed.`
- `Tax rate is required when tax is enabled.`
- `Payment allocation cannot exceed payment amount.`
- `Supplier invoice reference is missing. Review before posting.`
- `Manual batch override requires permission.`
- `WhatsApp message cannot include profit or cost fields.`

## 16. API Acceptance Checklist

- Every endpoint has a controller action.
- Every write endpoint has a Form Request.
- Every restricted endpoint has a policy check.
- Every response uses the standard envelope.
- Every list endpoint supports pagination.
- Every report endpoint supports date filters.
- Every visual report endpoint uses the same filters as its table report.
- Every mutation writes audit logs where required.
- Risky mutations use idempotency keys where required.
- API errors hide sensitive production details.

## 17. Production API Hardening

The API must behave predictably for browser clients, mobile clients, integrations, and slow networks.

Required rules:

- All API responses include or echo a request id so support can connect a user problem to logs.
- Mutating endpoints that post, cancel, import, export, back up, restore, or run a long job must accept an `Idempotency-Key` header.
- Duplicate idempotency keys for the same action should return the original result or a clear conflict response.
- Login, password reset, export, import, backup, and high-cost report endpoints must have rate limits.
- `429 Too Many Requests` responses must include a clear message and retry timing where useful.
- Pagination must have a documented maximum page size to protect database and browser performance.
- Filters must be allow-listed. Unknown filters should be ignored only if documented, otherwise return a validation error.
- Sorting must be allow-listed. Do not pass raw sort fields directly into queries.
- API errors must never include stack traces, SQL, secrets, filesystem paths, or private environment values in production.
- `/api/v1` is the stable production API namespace. Breaking changes require a new version or a documented deprecation window.
- Future public or partner integrations must use documented API keys, scoped permissions, audit logs, and rate limits.
- Generate or maintain an OpenAPI document when implementation begins so frontend, tests, and API clients share one contract.
