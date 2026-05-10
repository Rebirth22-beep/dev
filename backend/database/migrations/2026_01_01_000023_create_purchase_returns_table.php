<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_returns', function (Blueprint $table) {
            $table->id();
            $table->string('return_number')->unique();
            $table->foreignId('purchase_entry_id')->nullable()
                ->constrained('purchase_entries')->nullOnDelete();
            $table->foreignId('supplier_id')
                ->constrained('suppliers')->restrictOnDelete();
            $table->foreignId('party_id')->nullable()
                ->constrained('parties')->nullOnDelete();
            $table->foreignId('fiscal_year_id')
                ->constrained('fiscal_years')->restrictOnDelete();
            $table->date('return_date');
            $table->string('status')->default('draft');
            $table->bigInteger('subtotal_paisas')->default(0);
            $table->bigInteger('tax_paisas')->default(0);
            $table->bigInteger('total_paisas')->default(0);
            $table->text('reason')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('created_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['fiscal_year_id', 'return_date', 'status']);
            $table->index('purchase_entry_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_returns');
    }
};
