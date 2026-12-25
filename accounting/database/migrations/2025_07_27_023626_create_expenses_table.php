<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان هزینه
            $table->decimal('amount', 12, 2); // مبلغ هزینه
           $table->date('expense_date'); // تاریخ هزینه به صورت خودکار امروز
            $table->string('category')->nullable(); // نوع یا دسته‌بندی هزینه (اختیاری)
            $table->text('description')->nullable(); // توضیحات بیشتر
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};

