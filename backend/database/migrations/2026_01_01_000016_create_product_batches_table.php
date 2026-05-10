<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('batch_number');
            $table->date('expiry_date')->nullable();
            // purchase_entry_id is added later once purchase_entries exists; nullable for opening stock.
            $table->unsignedBigInteger('purchase_entry_id')->nullable();
            $table->decimal('quantity_in', 15, 3)->default(0);
            $table->decimal('quantity_out', 15, 3)->default(0);
            $table->decimal('current_quantity', 15, 3)->default(0);
            $table->bigInteger('cost_paisas')->default(0);
            $table->timestamps();

            $table->index(['product_id', 'batch_number']);
            $table->index('expiry_date');
            $table->index('purchase_entry_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};
