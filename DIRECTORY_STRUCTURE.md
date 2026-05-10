# Al-Ghani ERP - Planned Directory and File Structure

This file describes the target structure for the ERP implementation.
It is a planning document, not a guarantee that every file already exists.

Repository root:

```text
E:\dev\al-ghani-erp
```

Root rule: do not create an extra `al-ghani-erp/` folder. The current folder is the project root. The project was previously at `C:\Users\SMART\OneDrive\Documents\New project 2` and then `C:\dev\al-ghani-erp`; both paths are deprecated. The project must stay outside any cloud-synced folder permanently.

## Root Structure

```text
E:\dev\al-ghani-erp/
|-- ERP_MASTER_PLAN.md
|-- SKILL.md
|-- DIRECTORY_STRUCTURE.md
|-- README.md
|-- .gitignore
|-- .env.example
|-- docker-compose.yml
|-- docker-compose.prod.yml
|-- frontend/
|-- backend/
|-- docker/
|-- scripts/
|-- docs/
`-- .github/
```

Root hygiene rules:

- `.gitignore` must exclude `.env`, `.env.*` except safe examples, `vendor/`, `node_modules/`, build output, logs, caches, backups, database dumps, private keys, customer exports, and temporary upload folders.
- `.env.example` must include safe placeholder keys only.
- `README.md` must explain setup at a high level and point to the planning docs instead of duplicating them.
- GitHub workflow, template, and ownership files must live under `.github/`.
- Application code must be created by official scaffolding first, then customized with planned project files.
- Legacy/source recap files such as `AlGhani_ERP_Complete_Recap.md` and `AL_GHANI_FULL_THREAD_RECAP_CURRENT.md` may remain in the root as reference material, but they are not the current implementation structure.
- `CLAUDE.md` may remain in the root as an AI instruction mirror for compatible tools, but project rules stay in `SKILL.md`.

## Planning Documents

```text
docs/
|-- 01-architecture-and-stack.md
|-- 02-backend-blueprint.md
|-- 03-frontend-blueprint.md
|-- 04-database-schema-postgresql.md
|-- 05-api-contracts.md
|-- 06-page-and-route-plan.md
|-- 07-module-workflows.md
|-- 08-permissions-and-security.md
|-- 09-testing-and-qa.md
|-- 10-docker-vps-deployment.md
|-- 11-implementation-order.md
|-- 12-enterprise-roadmap.md
|-- 13-beginner-glossary.md
|-- 14-frontend-appearance-and-ux.md
|-- 15-business-logic-detailed-rules.md
|-- 16-customization-and-configuration.md
|-- 17-monetization-and-licensing.md
|-- 18-corporate-trust-security-and-compliance.md
|-- 19-reliability-sre-and-incident-response.md
|-- 20-support-onboarding-and-customer-success.md
|-- 21-release-roadmap-r0-to-r7.md
|-- 22-design-system-and-theme-tokens.md
|-- 23-report-builder-and-custom-fields.md
|-- 24-ai-implementation-prompts.md
|-- 25-existing-app-lessons-r1-to-r7.md
|-- 26-machine-readiness-and-dependency-bootstrap.md
|-- 27-visual-analytics-and-reporting.md
|-- 28-frontend-stack-optimization-and-customer-experience.md
|-- 29-github-ci-cd-and-repository-governance.md
|-- 30-handler-communication-and-task-reporting.md
|-- 31-document-production-readiness-audit.md
`-- 32-document-coherence-and-cross-reference-audit.md
```

## Docker and Infrastructure

```text
docker/
|-- nginx/
|   |-- nginx.conf
|   `-- default.conf
|-- php/
|   `-- Dockerfile
|-- node/
|   `-- Dockerfile
|-- postgres/
|   |-- init.sql
|   `-- backups/
`-- redis/
    `-- redis.conf
```

## Scripts and Operations

R1 includes local one-click setup and startup. Docker remains the standard development and production deployment path, but a non-technical local shop user must also have a shortcut or setup script that checks health before opening the ERP.

```text
scripts/
|-- setup/
|   |-- install-local.ps1
|   |-- install-local.sh
|   |-- first-run-setup.ps1
|   |-- first-run-setup.sh
|   |-- doctor.ps1
|   `-- doctor.sh
|-- windows/
|   |-- Start-AlGhaniERP.ps1
|   |-- Stop-AlGhaniERP.ps1
|   |-- Install-DesktopShortcut.ps1
|   |-- Install-LocalHttps.ps1
|   |-- Check-Environment.ps1
|   |-- Check-Health.ps1
|   |-- Run-Backup.ps1
|   `-- Verify-BackupRestore.ps1
`-- release/
    |-- smoke-local.ps1
    |-- smoke-production.sh
    `-- export-readiness-report.ps1
```

Script rules:

- Startup scripts may start services and open the app, but must not mutate business data.
- Destructive tasks such as restore, import, reconciliation, and cleanup need explicit confirmation.
- Dry-run mode is required for setup and readiness scripts.
- Logs must be readable by a non-technical operator.

```text
.github/
|-- CODEOWNERS
|-- PULL_REQUEST_TEMPLATE.md
|-- dependabot.yml
|-- ISSUE_TEMPLATE/
|   |-- bug_report.yml
|   |-- feature_request.yml
|   |-- security_review.yml
|   `-- production_readiness.yml
|-- pull_request_template/
|   |-- standard.md
|   |-- hotfix.md
|   `-- docs-only.md
`-- workflows/
    |-- backend-tests.yml
    |-- frontend-tests.yml
    |-- build.yml
    |-- docker-build.yml
    |-- codeql.yml
    |-- dependency-review.yml
    |-- staging-deploy.yml
    |-- production-deploy.yml
    |-- release.yml
    `-- scheduled-maintenance.yml
```

GitHub rules:

- Follow `docs/29-github-ci-cd-and-repository-governance.md` before creating or changing `.github/` files.
- Workflows use least-privilege permissions.
- Production deployment workflows use GitHub environments and approval rules where available.
- Do not commit `.env`, backups, database dumps, customer exports, logs, private keys, `vendor/`, or `node_modules/`.

## Frontend Structure

Stack: React 19, Vite 8, JavaScript JSX, React Router, Tailwind CSS v4, Radix UI Primitives, TanStack Query, TanStack Table, TanStack Virtual, Zustand, React Hook Form, Zod, Axios, date-fns, Lucide, Motion, Recharts, and later Apache ECharts for advanced BI.

```text
frontend/
|-- package.json
|-- vite.config.js
|-- eslint.config.js
|-- index.html
|-- .env.example
|-- public/
|   |-- favicon.ico
|   `-- logo.png
`-- src/
    |-- main.jsx
    |-- App.jsx
    |-- router/
    |   |-- router.jsx
    |   |-- routes.jsx
    |   |-- routeGuards.jsx
    |   `-- lazyRoutes.jsx
    |-- assets/
    |   |-- fonts/
    |   |-- images/
    |   `-- icons/
    |-- styles/
    |   |-- globals.css
    |   `-- print.css
    |-- constants/
    |   |-- roles.js
    |   |-- permissions.js
    |   |-- seasons.js
    |   |-- paymentTypes.js
    |   |-- invoiceStatus.js
    |   |-- routes.js
    |   `-- apiEndpoints.js
    |-- config/
    |   |-- axios.js
    |   `-- queryClient.js
    |-- observability/
    |   |-- errorReporter.js
    |   |-- performanceMarks.js
    |   `-- privacyScrubber.js
    |-- stores/
    |   |-- authStore.js
    |   |-- notificationStore.js
    |   `-- settingsStore.js
    |-- hooks/
    |   |-- useAuth.js
    |   |-- usePermission.js
    |   |-- useDebounce.js
    |   |-- usePrint.js
    |   |-- useToast.js
    |   |-- useLocalStorage.js
    |   `-- useConfirmDialog.js
    |-- services/
    |   |-- authService.js
    |   |-- dashboardService.js
    |   |-- saleInvoiceService.js
    |   |-- purchaseEntryService.js
    |   |-- salesReturnService.js
    |   |-- purchaseReturnService.js
    |   |-- customerService.js
    |   |-- supplierService.js
    |   |-- partyLedgerService.js
    |   |-- paymentService.js
    |   |-- workerService.js
    |   |-- partnerService.js
    |   |-- productService.js
    |   |-- batchService.js
    |   |-- stockAlertService.js
    |   |-- stockAdjustmentService.js
    |   |-- accountService.js
    |   |-- reportService.js
    |   |-- userService.js
    |   `-- settingService.js
    |-- utils/
    |   |-- formatCurrency.js
    |   |-- money.js
    |   |-- formatDate.js
    |   |-- calculateTotals.js
    |   |-- exportPdf.js
    |   |-- exportExcel.js
    |   |-- validators.js
    |   `-- animations.js
    |-- components/
    |   |-- layout/
    |   |   |-- AppShell.jsx
    |   |   |-- Sidebar.jsx
    |   |   |-- Topbar.jsx
    |   |   |-- SidebarNavItem.jsx
    |   |   `-- PageHeader.jsx
    |   |-- ui/
    |   |   |-- AppIcon.jsx
    |   |   |-- Button.jsx
    |   |   |-- Input.jsx
    |   |   |-- Select.jsx
    |   |   |-- Modal.jsx
    |   |   |-- Table.jsx
    |   |   |-- DataTable.jsx
    |   |   |-- Badge.jsx
    |   |   |-- Card.jsx
    |   |   |-- Tabs.jsx
    |   |   |-- Tooltip.jsx
    |   |   |-- Spinner.jsx
    |   |   |-- Alert.jsx
    |   |   |-- Pagination.jsx
    |   |   |-- EmptyState.jsx
    |   |   |-- ErrorState.jsx
    |   |   |-- ConfirmDialog.jsx
    |   |   |-- FilterBar.jsx
    |   |   `-- StatusBadge.jsx
    |   |-- primitives/
    |   |   |-- RadixDialog.jsx
    |   |   |-- RadixDropdown.jsx
    |   |   |-- RadixPopover.jsx
    |   |   |-- RadixSelect.jsx
    |   |   |-- RadixTabs.jsx
    |   |   `-- RadixTooltip.jsx
    |   |-- table/
    |   |   |-- DataTable.jsx
    |   |   |-- VirtualTable.jsx
    |   |   |-- TableToolbar.jsx
    |   |   |-- ColumnVisibilityMenu.jsx
    |   |   |-- ColumnOrderMenu.jsx
    |   |   `-- tablePreferences.js
    |   |-- command/
    |   |   `-- CommandMenu.jsx
    |   |-- forms/
    |   |   |-- SearchPartyInput.jsx
    |   |   |-- SearchProductInput.jsx
    |   |   |-- DatePicker.jsx
    |   |   |-- MoneyInput.jsx
    |   |   |-- TaxFields.jsx
    |   |   |-- SeasonToggle.jsx
    |   |   |-- UnitCartonSelector.jsx
    |   |   |-- BillBookField.jsx
    |   |   |-- LastPriceHint.jsx
    |   |   `-- BatchExpiryHint.jsx
    |   |-- guards/
    |   |   |-- AuthGuard.jsx
    |   |   `-- RoleGuard.jsx
    |   |-- motion/
    |   |   |-- AnimatedPage.jsx
    |   |   |-- FadeIn.jsx
    |   |   `-- AnimatedList.jsx
    |   |-- charts/
    |   |   |-- ChartCard.jsx
    |   |   |-- KpiStatCard.jsx
    |   |   |-- TrendLineChart.jsx
    |   |   |-- ComparisonBarChart.jsx
    |   |   |-- CategoryDonutChart.jsx
    |   |   |-- AgingBucketChart.jsx
    |   |   |-- StockMovementChart.jsx
    |   |   |-- CashFlowChart.jsx
    |   |   |-- ReportVisualToolbar.jsx
    |   |   |-- ChartEmptyState.jsx
    |   |   |-- ChartErrorState.jsx
    |   |   `-- chartTheme.js
    |   `-- print/
    |       |-- PrintWrapper.jsx
    |       |-- InvoicePrintLayout.jsx
    |       `-- ReportPrintLayout.jsx
    `-- pages/
        |-- auth/
        |   |-- LoginPage.jsx
        |   `-- ForgotPasswordPage.jsx
        |-- dashboard/
        |   |-- DashboardPage.jsx
        |   |-- components/
        |   |   |-- KpiCard.jsx
        |   |   |-- SalesChart.jsx
        |   |   |-- SalesTrendChart.jsx
        |   |   |-- PurchaseTrendChart.jsx
        |   |   |-- ReceivablePayableChart.jsx
        |   |   |-- StockRiskChart.jsx
        |   |   |-- CashPositionChart.jsx
        |   |   |-- StockAlertWidget.jsx
        |   |   `-- RecentBillsWidget.jsx
        |   `-- hooks/
        |       `-- useDashboardData.js
        |-- trading/
        |   |-- sales-invoices/
        |   |   |-- SalesInvoicePage.jsx
        |   |   |-- SalesInvoiceFormPage.jsx
        |   |   |-- components/
        |   |   |   |-- InvoiceHeader.jsx
        |   |   |   |-- ProductLineTable.jsx
        |   |   |   |-- ProductBrowserModal.jsx
        |   |   |   |-- PartyWiseBillsModal.jsx
        |   |   |   |-- RecentBillsDrawer.jsx
        |   |   |   |-- InvoiceFooter.jsx
        |   |   |   `-- SplitPaymentModal.jsx
        |   |   `-- hooks/
        |   |       |-- useSaleInvoice.js
        |   |       `-- useDraftRestore.js
        |   |-- purchase-entry/
        |   |   |-- PurchaseEntryPage.jsx
        |   |   |-- PurchaseEntryFormPage.jsx
        |   |   |-- components/
        |   |   |   |-- PurchaseHeader.jsx
        |   |   |   `-- PurchaseLineTable.jsx
        |   |   `-- hooks/
        |   |       `-- usePurchaseEntry.js
        |   |-- sales-returns/
        |   |   |-- SalesReturnPage.jsx
        |   |   |-- SalesReturnFormPage.jsx
        |   |   |-- components/
        |   |   |   `-- ReturnLineTable.jsx
        |   |   `-- hooks/
        |   |       `-- useSalesReturn.js
        |   `-- purchase-returns/
        |       |-- PurchaseReturnPage.jsx
        |       |-- PurchaseReturnFormPage.jsx
        |       |-- components/
        |       |   `-- PurchaseReturnLineTable.jsx
        |       `-- hooks/
        |           `-- usePurchaseReturn.js
        |-- parties/
        |   |-- customers/
        |   |   |-- CustomerListPage.jsx
        |   |   |-- CustomerFormPage.jsx
        |   |   |-- CustomerLedgerPage.jsx
        |   |   |-- components/
        |   |   |   |-- CustomerTable.jsx
        |   |   |   `-- CustomerLedgerTable.jsx
        |   |   `-- hooks/
        |   |       `-- useCustomer.js
        |   |-- suppliers/
        |   |   |-- SupplierListPage.jsx
        |   |   |-- SupplierFormPage.jsx
        |   |   |-- SupplierLedgerPage.jsx
        |   |   |-- components/
        |   |   |   |-- SupplierTable.jsx
        |   |   |   `-- SupplierLedgerTable.jsx
        |   |   `-- hooks/
        |   |       `-- useSupplier.js
        |   |-- party-ledger/
        |   |   |-- PartyLedgerPage.jsx
        |   |   |-- components/
        |   |   |   `-- PartyLedgerTable.jsx
        |   |   `-- hooks/
        |   |       `-- usePartyLedger.js
        |   |-- worker-khata/
        |   |   |-- WorkerKhataPage.jsx
        |   |   |-- components/
        |   |   |   |-- DailyWageTab.jsx
        |   |   |   |-- MonthlySalaryTab.jsx
        |   |   |   |-- WorkerAttendanceTable.jsx
        |   |   |   |-- WorkerPaymentModal.jsx
        |   |   |   `-- WorkerFormModal.jsx
        |   |   `-- hooks/
        |   |       `-- useWorkerKhata.js
        |   `-- partners/
        |       |-- PartnerListPage.jsx
        |       |-- PartnerFormPage.jsx
        |       |-- PartnerLedgerPage.jsx
        |       |-- components/
        |       |   `-- PartnerTable.jsx
        |       `-- hooks/
        |           `-- usePartner.js
        |-- stock/
        |   |-- product-register/
        |   |   |-- ProductRegisterPage.jsx
        |   |   |-- ProductFormPage.jsx
        |   |   |-- components/
        |   |   |   `-- ProductTable.jsx
        |   |   `-- hooks/
        |   |       `-- useProduct.js
        |   |-- batch-tracking/
        |   |   |-- BatchTrackingPage.jsx
        |   |   |-- components/
        |   |   |   `-- BatchTable.jsx
        |   |   `-- hooks/
        |   |       `-- useBatch.js
        |   |-- stock-alerts/
        |   |   |-- StockAlertPage.jsx
        |   |   |-- components/
        |   |   |   `-- StockAlertTable.jsx
        |   |   `-- hooks/
        |   |       `-- useStockAlert.js
        |   `-- stock-adjustments/
        |       |-- StockAdjustmentPage.jsx
        |       |-- StockAdjustmentFormPage.jsx
        |       |-- components/
        |       |   `-- AdjustmentTable.jsx
        |       `-- hooks/
        |           `-- useStockAdjustment.js
        |-- accounts/
        |   |-- AccountsPage.jsx
        |   |-- general-ledger/
        |   |   |-- GeneralLedgerPage.jsx
        |   |   |-- components/
        |   |   |   `-- LedgerTable.jsx
        |   |   `-- hooks/
        |   |       `-- useGeneralLedger.js
        |   |-- trial-balance/
        |   |   |-- TrialBalancePage.jsx
        |   |   |-- components/
        |   |   |   `-- TrialBalanceTable.jsx
        |   |   `-- hooks/
        |   |       `-- useTrialBalance.js
        |   |-- profit-loss/
        |   |   |-- ProfitLossPage.jsx
        |   |   |-- components/
        |   |   |   `-- ProfitLossTable.jsx
        |   |   `-- hooks/
        |   |       `-- useProfitLoss.js
        |   |-- balance-sheet/
        |   |   |-- BalanceSheetPage.jsx
        |   |   |-- components/
        |   |   |   `-- BalanceSheetTable.jsx
        |   |   `-- hooks/
        |   |       `-- useBalanceSheet.js
        |   `-- cash-flow/
        |       |-- CashFlowPage.jsx
        |       |-- components/
        |       |   `-- CashFlowTable.jsx
        |       `-- hooks/
        |           `-- useCashFlow.js
        |-- payments/
        |   |-- PaymentListPage.jsx
        |   |-- PaymentFormPage.jsx
        |   |-- PaymentDetailPage.jsx
        |   |-- components/
        |   |   |-- PaymentHeader.jsx
        |   |   |-- PaymentAllocationTable.jsx
        |   |   |-- PartyBalancePreview.jsx
        |   |   `-- PaymentMethodSelect.jsx
        |   `-- hooks/
        |       `-- usePayment.js
        |-- reports/
        |   |-- ReportsPage.jsx
        |   |-- VisualAnalyticsPage.jsx
        |   |-- reportCatalog.js
        |   |-- components/
        |   |   |-- ReportPicker.jsx
        |   |   |-- ReportFilterBar.jsx
        |   |   |-- ReportSummaryCards.jsx
        |   |   |-- ReportTable.jsx
        |   |   |-- ReportExportButtons.jsx
        |   |   |-- ReportVisualSection.jsx
        |   |   |-- ReportChartGrid.jsx
        |   |   |-- ReportDrilldownDrawer.jsx
        |   |   |-- ReportInsightList.jsx
        |   |   |-- SalesReportView.jsx
        |   |   |-- PurchaseReportView.jsx
        |   |   |-- StockReportView.jsx
        |   |   |-- PartyReportView.jsx
        |   |   |-- WorkerReportView.jsx
        |   |   `-- FinancialReportView.jsx
        |   |-- hooks/
        |   |   |-- useReports.js
        |   |   |-- useReportExport.js
        |   |   |-- useReportVisuals.js
        |   |   `-- useAnalyticsDrilldown.js
        |   `-- utils/
        |       |-- reportColumns.js
        |       |-- reportFormatters.js
        |       |-- chartFormatters.js
        |       `-- chartExportHelpers.js
        `-- settings/
            |-- SettingsPage.jsx
            |-- components/
            |   |-- UserManagementTab.jsx
            |   |-- RoleManagementTab.jsx
            |   |-- CompanySettingsTab.jsx
            |   |-- FiscalYearTab.jsx
            |   |-- TaxSettingsTab.jsx
            |   `-- ModuleSettingsTab.jsx
            `-- hooks/
                `-- useSettings.js
```

## Backend Structure

Stack: Laravel 13, PHP 8.4, PostgreSQL 18, Redis 8, Sanctum, REST API.

```text
backend/
|-- artisan
|-- composer.json
|-- .env.example
|-- app/
|   |-- Http/
|   |   |-- Controllers/
|   |   |   `-- Api/
|   |   |       `-- V1/
|   |   |           |-- AuthController.php
|   |   |           |-- DashboardController.php
|   |   |           |-- SaleInvoiceController.php
|   |   |           |-- PurchaseEntryController.php
|   |   |           |-- SalesReturnController.php
|   |   |           |-- PurchaseReturnController.php
|   |   |           |-- CustomerController.php
|   |   |           |-- SupplierController.php
|   |   |           |-- PartyLedgerController.php
|   |   |           |-- WorkerController.php
|   |   |           |-- WorkerAttendanceController.php
|   |   |           |-- WorkerSalaryController.php
|   |   |           |-- PartnerController.php
|   |   |           |-- ProductController.php
|   |   |           |-- BatchController.php
|   |   |           |-- StockAlertController.php
|   |   |           |-- StockAdjustmentController.php
|   |   |           |-- GeneralLedgerController.php
|   |   |           |-- TrialBalanceController.php
|   |   |           |-- ProfitLossController.php
|   |   |           |-- BalanceSheetController.php
|   |   |           |-- CashFlowController.php
|   |   |           |-- ReportController.php
|   |   |           |-- AnalyticsController.php
|   |   |           |-- ReportVisualizationController.php
|   |   |           |-- PaymentController.php
|   |   |           |-- WhatsAppMessageController.php
|   |   |           |-- LookupController.php
|   |   |           |-- UserController.php
|   |   |           `-- SettingController.php
|   |   |-- Middleware/
|   |   |   |-- RoleMiddleware.php
|   |   |   |-- EnsureTokenIsValid.php
|   |   |   `-- ForceJsonResponse.php
|   |   `-- Requests/
|   |       |-- Auth/
|   |       |-- SaleInvoice/
|   |       |-- PurchaseEntry/
|   |       |-- SalesReturn/
|   |       |-- PurchaseReturn/
|   |       |-- Customer/
|   |       |-- Supplier/
|   |       |-- Worker/
|   |       |-- Partner/
|   |       |-- Product/
|   |       |-- Payment/
|   |       |-- Lookup/
|   |       |-- StockAdjustment/
|   |       |-- Reports/
|   |       |-- User/
|   |       `-- Setting/
|   |-- Models/
|   |-- Services/
|   |-- Repositories/
|   |-- Policies/
|   |-- Resources/
|   |-- Observers/
|   |-- Events/
|   |-- Listeners/
|   |-- Jobs/
|   |-- Enums/
|   |-- Support/
|   `-- Exceptions/
|-- database/
|   |-- migrations/
|   |-- seeders/
|   `-- factories/
|-- routes/
|   |-- api.php
|   |-- auth.php
|   `-- console.php
|-- tests/
|   |-- Feature/
|   `-- Unit/
`-- config/
    |-- app.php
    |-- auth.php
    |-- database.php
    |-- sanctum.php
    |-- queue.php
    |-- cache.php
    `-- erp.php
```

## Backend Core File Groups

```text
backend/app/Models/
|-- User.php
|-- Role.php
|-- Permission.php
|-- Setting.php
|-- SaleInvoice.php
|-- SaleInvoiceLine.php
|-- PurchaseEntry.php
|-- PurchaseEntryLine.php
|-- SalesReturn.php
|-- SalesReturnLine.php
|-- PurchaseReturn.php
|-- PurchaseReturnLine.php
|-- Party.php
|-- Customer.php
|-- Supplier.php
|-- Partner.php
|-- Worker.php
|-- WorkerAttendance.php
|-- WorkerSalary.php
|-- Product.php
|-- ProductBatch.php
|-- PartyProductPriceHistory.php
|-- StockMovement.php
|-- StockAdjustment.php
|-- StockAlert.php
|-- JournalEntry.php
|-- JournalEntryLine.php
|-- Payment.php
|-- PaymentAllocation.php
|-- ChartOfAccount.php
|-- FiscalYear.php
|-- TaxRate.php
|-- AuditLog.php
|-- Attachment.php
`-- WhatsAppMessageLog.php
```

```text
backend/app/Services/
|-- AuthService.php
|-- Sales/
|   |-- SaleInvoiceService.php
|   `-- SalesReturnService.php
|-- Purchases/
|   |-- PurchaseEntryService.php
|   `-- PurchaseReturnService.php
|-- Stock/
|   |-- StockLedgerService.php
|   |-- StockAlertService.php
|   |-- StockAdjustmentService.php
|   `-- BatchService.php
|-- Accounting/
|   |-- JournalService.php
|   |-- PartyLedgerService.php
|   |-- PaymentService.php
|   `-- DocumentSequenceService.php
|-- Lookups/
|   |-- ProductLookupService.php
|   |-- PartyLookupService.php
|   `-- LookupSettingService.php
|-- Messaging/
|   `-- WhatsAppMessageService.php
|-- Reports/
|   |-- SalesReportService.php
|   |-- PurchaseReportService.php
|   |-- StockReportService.php
|   |-- FinancialReportService.php
|   |-- PartyReportService.php
|   |-- WorkerReportService.php
|   |-- ReportExportService.php
|   |-- ReportVisualizationService.php
|   |-- AnalyticsQueryService.php
|   |-- SalesAnalyticsService.php
|   |-- PurchaseAnalyticsService.php
|   |-- StockAnalyticsService.php
|   |-- PartyAnalyticsService.php
|   |-- WorkerAnalyticsService.php
|   `-- FinancialAnalyticsService.php
|-- Operations/
|   |-- BackupService.php
|   |-- RestoreService.php
|   |-- HealthService.php
|   |-- ReadinessReportService.php
|   `-- AuditLogService.php
|-- WorkerKhataService.php
|-- TaxService.php
`-- ImportExportService.php
```

```text
backend/database/migrations/
|-- 2026_01_01_000001_create_roles_table.php
|-- 2026_01_01_000002_create_permissions_table.php
|-- 2026_01_01_000003_create_users_table.php
|-- 2026_01_01_000004_create_settings_table.php
|-- 2026_01_01_000005_create_fiscal_years_table.php
|-- 2026_01_01_000006_create_chart_of_accounts_table.php
|-- 2026_01_01_000007_create_parties_table.php
|-- 2026_01_01_000008_create_customers_table.php
|-- 2026_01_01_000009_create_suppliers_table.php
|-- 2026_01_01_000010_create_partners_table.php
|-- 2026_01_01_000011_create_workers_table.php
|-- 2026_01_01_000012_create_worker_attendances_table.php
|-- 2026_01_01_000013_create_worker_salaries_table.php
|-- 2026_01_01_000014_create_products_table.php
|-- 2026_01_01_000015_create_product_batches_table.php
|-- 2026_01_01_000016_create_sale_invoices_table.php
|-- 2026_01_01_000017_create_sale_invoice_lines_table.php
|-- 2026_01_01_000018_create_purchase_entries_table.php
|-- 2026_01_01_000019_create_purchase_entry_lines_table.php
|-- 2026_01_01_000020_create_sales_returns_table.php
|-- 2026_01_01_000021_create_sales_return_lines_table.php
|-- 2026_01_01_000022_create_purchase_returns_table.php
|-- 2026_01_01_000023_create_purchase_return_lines_table.php
|-- 2026_01_01_000024_create_stock_movements_table.php
|-- 2026_01_01_000025_create_stock_adjustments_table.php
|-- 2026_01_01_000026_create_stock_alerts_table.php
|-- 2026_01_01_000027_create_journal_entries_table.php
|-- 2026_01_01_000028_create_journal_entry_lines_table.php
|-- 2026_01_01_000029_create_tax_rates_table.php
|-- 2026_01_01_000030_create_audit_logs_table.php
|-- 2026_01_01_000031_create_attachments_table.php
|-- 2026_01_01_000032_create_party_product_price_history_table.php
|-- 2026_01_01_000033_create_payments_table.php
|-- 2026_01_01_000034_create_payment_allocations_table.php
`-- 2026_01_01_000035_create_whatsapp_message_logs_table.php
```

## Test Structure

```text
backend/tests/
|-- Feature/
|   |-- Auth/
|   |-- SaleInvoice/
|   |-- PurchaseEntry/
|   |-- Stock/
|   |-- Accounts/
|   |-- Reports/
|   |-- Operations/
|   `-- Settings/
`-- Unit/
    |-- Services/
    |-- Repositories/
    `-- Support/
```

```text
frontend/src/
|-- __tests__/
|-- test/
|   |-- setup.js
|   |-- testUtils.jsx
|   |-- msw/
|   |   |-- handlers.js
|   |   |-- server.js
|   |   `-- browser.js
|   `-- accessibility/
|       `-- axe.js
`-- pages/
    `-- each module keeps focused page and hook tests near the module when useful
```
