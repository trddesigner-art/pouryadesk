<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('invoices', function (Blueprint $table) {
        $table->unsignedBigInteger('bank_id')->nullable()->after('customer_id');
        $table->foreign('bank_id')->references('id')->on('banks')->onDelete('set null');
    });
}

public function down()
{
    Schema::table('invoices', function (Blueprint $table) {
        $table->dropForeign(['bank_id']);
        $table->dropColumn('bank_id');
    });
}

};
