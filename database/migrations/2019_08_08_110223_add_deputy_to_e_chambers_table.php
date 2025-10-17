<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDeputyToEChambersTable extends Migration
{
    public function up()
    {
        Schema::table('e_chambers', function (Blueprint $table) {
            $table->string('deputy')->default('');
        });
    }

    public function down()
    {
        Schema::table('e_chambers', function (Blueprint $table) {
            $table->dropColumn('deputy');
        });
    }
}