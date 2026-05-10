<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_return_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_return_id')
                ->constrained('purchase_returns')->cascadeOnDelete();
            $table->foreignId('purchase_entry_line_id')->nullable()
                ->constrained('purchase_entry_lines')->nullOnDelete();
            $table->foreignId('product_id')
                ->constrained('products')->restrictOnDelete();
            $table->foreignId('product_batch_id')->nullable()
                ->constrained('product_batches')->nullOnDelete();
            $table->decimal('quantity', 15, 3);
            $table->bigInteger('unit_cost_paisas');
            $table->bigInteger('tax_paisas')->default(0);
            $table->bigInteger('line_total_paisas');
            $table->timestamps();

            $table->index('purchase_return_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_return_lines');
    }
};
