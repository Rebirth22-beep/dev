<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('pay_type'); // daily | monthly
            $table->bigInteger('daily_wage_paisas')->default(0);
            $table->bigInteger('monthly_salary_paisas')->default(0);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('pay_type');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workers');
    }
};
