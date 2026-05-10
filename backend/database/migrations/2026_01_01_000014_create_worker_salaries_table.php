<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worker_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained('workers')->restrictOnDelete();
            $table->date('salary_month'); // first day of the salary month
            $table->bigInteger('amount_paisas');
            $table->bigInteger('paid_paisas')->default(0);
            $table->date('payment_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['worker_id', 'salary_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_salaries');
    }
};
