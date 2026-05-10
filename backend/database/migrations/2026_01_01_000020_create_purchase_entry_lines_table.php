<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_entry_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_entry_id')
                ->constrained('purchase_entries')->cascadeOnDelete();
            $table->foreignId('product_id')
                ->constrained('products')->restrictOnDelete();
            $table->string('batch_number')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('quantity', 15, 3);
            $table->bigInteger('unit_cost_paisas');
            $table->bigInteger('discount_paisas')->default(0);
            $table->bigInteger('tax_paisas')->default(0);
            $table->bigInteger('line_total_paisas');
            $table->timestamps();

            $table->index('purchase_entry_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_entry_lines');
    }
};
