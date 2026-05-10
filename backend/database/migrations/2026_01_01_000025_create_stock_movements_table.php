<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('products')->restrictOnDelete();
            $table->foreignId('product_batch_id')->nullable()
                ->constrained('product_batches')->nullOnDelete();
            // Polymorphic source for sale_invoice / purchase_entry / sales_return / purchase_return / stock_adjustment.
            $table->string('source_type');
            $table->unsignedBigInteger('source_id');
            $table->string('movement_type'); // purchase | sale | sales_return | purchase_return | adjustment_in | adjustment_out | opening_balance
            $table->decimal('quantity_in', 15, 3)->default(0);
            $table->decimal('quantity_out', 15, 3)->default(0);
            $table->decimal('balance_after', 15, 3)->default(0);
            $table->date('movement_date');
            $table->string('notes')->nullable();
            $table->foreignId('created_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['product_id', 'movement_date']);
            $table->index(['product_id', 'movement_date', 'movement_type']);
            $table->index(['source_type', 'source_id']);
            $table->index('product_batch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
