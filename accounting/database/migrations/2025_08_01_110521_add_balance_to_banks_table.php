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
    Schema::table('banks', function (Blueprint $table) {
        $table->bigInteger('balance')->default(0);
    });
}

public function down()
{
    Schema::table('banks', function (Blueprint $table) {
        $table->dropColumn('balance');
    });
}

};
