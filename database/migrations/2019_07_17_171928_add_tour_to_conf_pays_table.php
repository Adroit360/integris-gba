<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTourToConfPaysTable extends Migration
{
    public function up()
    {
        Schema::table('conf_pays', function (Blueprint $table) {
            $table->tinyInteger('tour')->default(0);
        });
    }

    public function down()
    {
        Schema::table('conf_pays', function (Blueprint $table) {
            $table->dropColumn('tour');
        });
    }
}
