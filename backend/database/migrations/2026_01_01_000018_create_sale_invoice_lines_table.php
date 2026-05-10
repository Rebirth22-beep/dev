<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_invoice_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_invoice_id')
                ->constrained('sale_invoices')->cascadeOnDelete();
            $table->foreignId('product_id')
                ->constrained('products')->restrictOnDelete();
            $table->foreignId('product_batch_id')->nullable()
                ->constrained('product_batches')->nullOnDelete();
            $table->string('description')->nullable();
            $table->decimal('quantity', 15, 3);
            $table->bigInteger('unit_price_paisas');
            $table->bigInteger('discount_paisas')->default(0);
            $table->bigInteger('tax_paisas')->default(0);
            $table->bigInteger('line_total_paisas');
            $table->timestamps();

            $table->index('sale_invoice_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_invoice_lines');
    }
};
