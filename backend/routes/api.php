<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\SaleInvoiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - /api/v1
|--------------------------------------------------------------------------
|
| Endpoint paths must match `frontend/src/constants/apiEndpoints.js`.
| All public endpoints sit outside the auth:sanctum group; everything
| else lives inside the protected group.
|
*/

Route::prefix('v1')->group(function () {

    // Public: login only.
    Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');

    // Everything below requires a valid Sanctum token.
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::get('/auth/me', [AuthController::class, 'me'])->name('auth.me');
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

        // Sale Invoices
        Route::get('/sale-invoices', [SaleInvoiceController::class, 'index'])->name('sale-invoices.index');
        Route::post('/sale-invoices', [SaleInvoiceController::class, 'store'])->name('sale-invoices.store');
        Route::get('/sale-invoices/{sale_invoice}', [SaleInvoiceController::class, 'show'])->name('sale-invoices.show');
        Route::post('/sale-invoices/{sale_invoice}/post', [SaleInvoiceController::class, 'post'])->name('sale-invoices.post');
        Route::post('/sale-invoices/{sale_invoice}/cancel', [SaleInvoiceController::class, 'cancel'])->name('sale-invoices.cancel');

        // Lookups (used by invoice form dropdowns)
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/product-lookup', [ProductController::class, 'lookup'])->name('products.lookup');
    });
});
