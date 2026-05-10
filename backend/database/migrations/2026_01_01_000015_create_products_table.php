<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->nullable()->unique();
            $table->string('unit')->default('unit'); // base unit, e.g. piece / kg / litre
            $table->string('pack_size')->nullable();
            $table->unsignedInteger('units_per_carton')->nullable();
            $table->string('category')->nullable();
            $table->bigInteger('default_sale_price_paisas')->default(0);
            $table->bigInteger('default_purchase_price_paisas')->default(0);
            $table->decimal('low_stock_threshold', 15, 3)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
            $table->index('category');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
