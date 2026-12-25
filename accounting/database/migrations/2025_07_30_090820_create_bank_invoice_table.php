<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bank_invoice', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->foreignId('bank_id')->constrained()->onDelete('cascade');
            $table->integer('amount_received')->default(0); // اگر مبلغ دریافتی رو ذخیره می‌کنی
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('bank_invoice');
    }
};
