<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAmountToGreenlistsTable extends Migration
{
    public function up()
    {
        Schema::table('greenlists', function (Blueprint $table) {
            $table->decimal('amount', 8, 2)->default(0);
        });
    }

    public function down()
    {
        Schema::table('greenlists', function (Blueprint $table) {
            $table->dropColumn('amount');
        });
    }
}
