<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('adjustment_number')->unique();
            $table->foreignId('product_id')
                ->constrained('products')->restrictOnDelete();
            $table->foreignId('product_batch_id')->nullable()
                ->constrained('product_batches')->nullOnDelete();
            $table->foreignId('fiscal_year_id')
                ->constrained('fiscal_years')->restrictOnDelete();
            $table->date('adjustment_date');
            $table->string('direction'); // in | out
            $table->decimal('quantity', 15, 3);
            $table->text('reason'); // required per docs/02 §8
            $table->string('status')->default('draft');
            $table->timestamp('posted_at')->nullable();
            $table->foreignId('created_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['fiscal_year_id', 'adjustment_date']);
            $table->index('product_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
