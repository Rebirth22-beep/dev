<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Al-Ghani ERP - Application Defaults
|--------------------------------------------------------------------------
|
| One source of truth for ERP-wide defaults that are not managed at
| runtime through the `settings` table. Settings rows can override most
| of these per company at startup; values here are the safe fallbacks.
|
| See docs/01-architecture-and-stack.md, docs/15-business-logic-detailed-rules.md,
| docs/16-customization-and-configuration.md.
|
*/

return [

    'api' => [
        'prefix' => 'v1',
    ],

    'money' => [
        // All money is stored as integer paisas. UI shows rupees.
        'currency_code' => 'PKR',
        'currency_symbol' => 'Rs',
        'paisas_per_rupee' => 100,
        'display_decimal_places' => 2,
    ],

    'fiscal_year' => [
        // Pakistan fiscal year defaults to July 1 - June 30. Configurable in settings.
        'default_start_month' => 7,
        'default_start_day' => 1,
        // Block normal posting in closed fiscal years unless admin explicitly reopens.
        'block_posting_when_closed' => true,
    ],

    'tax' => [
        // Al-Ghani tax mode: customers may have tax disabled per invoice; suppliers
        // record `tax_deducted_paisas`; NTN/STRN are optional company fields.
        // Posted invoices never receive retroactive tax changes.
        'enabled_default' => false,
        'allow_disable_per_invoice' => true,
        'lock_posted_documents' => true,
    ],

    'pricing' => [
        // FIFO uses batch costs in date order. AVERAGE uses weighted average cost.
        'profit_method' => env('ERP_PROFIT_METHOD', 'FIFO'),
        // Suggest default sale price + last-customer-price + average cost on line entry.
        'show_price_suggestion' => true,
    ],

    'stock' => [
        // FIFO_AUTO selects the oldest batch automatically; MANUAL requires staff to choose.
        'picking_mode' => env('ERP_STOCK_PICKING_MODE', 'FIFO_AUTO'),
        // Block negative stock unless an explicit setting allows it later.
        'allow_negative_stock' => false,
        // Default low-stock threshold for products that have not configured one.
        'default_low_stock_threshold' => 5,
        // R1 single-location mode. Multi-warehouse arrives in a later release.
        'single_location_mode' => true,
    ],

    'printing' => [
        // A4 or A5 invoice prints. The user can switch per print or change the default.
        'default_size' => env('ERP_PRINT_DEFAULT_SIZE', 'A4'),
        'show_company_logo' => true,
        'show_signature_line' => true,
    ],

    'invoice' => [
        // Sale invoice number pattern. {YEAR} = fiscal year start year, {SEQ} = padded sequence.
        'sale_invoice_pattern' => 'SI-{YEAR}-{SEQ}',
        'purchase_entry_pattern' => 'PUR-{YEAR}-{SEQ}',
        'sales_return_pattern' => 'SR-{YEAR}-{SEQ}',
        'purchase_return_pattern' => 'PR-{YEAR}-{SEQ}',
        'journal_pattern' => 'JV-{YEAR}-{SEQ}',
        'stock_adjustment_pattern' => 'ADJ-{YEAR}-{SEQ}',
        'sequence_padding' => 5,
        // Allow optional manual bill-book number on sale invoices.
        'allow_bill_book_number' => true,
    ],

    'whatsapp' => [
        // R1 generates message text only; sending stays manual until R2.
        'enabled' => false,
        'never_block_posting' => true,
    ],

    'access_import' => [
        // Legacy Microsoft Access import (preview -> validate -> queue) arrives in R2.
        'enabled' => false,
    ],

    'modules' => [
        // R1 production core modules. Disabled modules hide UI and block backend routes.
        'sales' => true,
        'purchases' => true,
        'sales_returns' => true,
        'purchase_returns' => true,
        'customers' => true,
        'suppliers' => true,
        'partners' => true,
        'workers' => true,
        'products' => true,
        'batches' => true,
        'stock_alerts' => true,
        'stock_adjustments' => true,
        'tax' => true,
        'reports' => true,
        // Enterprise-roadmap modules (default off in R1).
        'approvals' => false,
        'attachments' => false,
        'barcode' => false,
        'multi_warehouse' => false,
        'multi_branch' => false,
        'whatsapp' => false,
        'access_import' => false,
    ],

    'audit' => [
        // Always log: post, cancel, return, adjust, import, export, restore.
        // Master-data create/update/delete are also logged at policy level.
        'log_user_agent' => true,
        'log_ip_address' => true,
    ],

    'readiness' => [
        // Items the readiness check verifies before declaring the system healthy.
        'check_database' => true,
        'check_redis' => true,
        'check_storage_writable' => true,
        'check_queue' => true,
        'check_scheduler' => true,
        'check_app_url' => true,
    ],

];
