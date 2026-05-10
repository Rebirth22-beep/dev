<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->unique()
                ->constrained('products')->cascadeOnDelete();
            $table->decimal('threshold', 15, 3)->default(0);
            $table->decimal('current_quantity', 15, 3)->default(0);
            $table->string('status')->default('ok'); // ok | low | critical | out_of_stock
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_alerts');
    }
};
