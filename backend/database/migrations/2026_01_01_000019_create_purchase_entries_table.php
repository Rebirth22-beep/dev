<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_entries', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_number')->unique();
            $table->foreignId('supplier_id')
                ->constrained('suppliers')->restrictOnDelete();
            $table->foreignId('party_id')->nullable()
                ->constrained('parties')->nullOnDelete();
            $table->foreignId('fiscal_year_id')
                ->constrained('fiscal_years')->restrictOnDelete();
            $table->date('purchase_date');
            $table->string('payment_type')->default('cash');
            $table->string('status')->default('draft');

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

            $table->index(['fiscal_year_id', 'purchase_date', 'status']);
            $table->index('supplier_id');
            $table->index('status');
        });

        // Now that purchase_entries exists, attach the FK on product_batches.
        Schema::table('product_batches', function (Blueprint $table) {
            $table->foreign('purchase_entry_id')
                ->references('id')->on('purchase_entries')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('product_batches', function (Blueprint $table) {
            $table->dropForeign(['purchase_entry_id']);
        });

        Schema::dropIfExists('purchase_entries');
    }
};
