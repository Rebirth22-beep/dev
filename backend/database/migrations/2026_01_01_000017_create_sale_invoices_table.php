<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->string('bill_book_number')->nullable();
            $table->foreignId('customer_id')->nullable()
                ->constrained('customers')->nullOnDelete();
            $table->foreignId('party_id')->nullable()
                ->constrained('parties')->nullOnDelete();
            $table->foreignId('fiscal_year_id')
                ->constrained('fiscal_years')->restrictOnDelete();
            $table->date('invoice_date');
            $table->string('season')->default('none');
            $table->string('payment_type')->default('cash'); // cash | credit | split
            $table->string('status')->default('draft'); // draft | posted | cancelled

            $table->bigInteger('subtotal_paisas')->default(0);
            $table->bigInteger('discount_paisas')->default(0);
            $table->bigInteger('taxable_paisas')->default(0);
            $table->bigInteger('tax_paisas')->default(0);
            $table->bigInteger('total_paisas')->default(0);
            $table->bigInteger('paid_paisas')->default(0);
            $table->bigInteger('balance_paisas')->default(0);

            $table->timestamp('posted_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('created_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['fiscal_year_id', 'invoice_date', 'status']);
            $table->index('customer_id');
            $table->index('party_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_invoices');
    }
};
