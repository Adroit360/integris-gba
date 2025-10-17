<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAcceptDateToPupilsTable extends Migration
{
    public function up()
    {
        Schema::table('pupils', function (Blueprint $table) {
            $table->string('accept_date')->default('')->after('end_date');
        });
    }

    public function down()
    {
        Schema::table('pupils', function (Blueprint $table) {
            $table->dropColumn('accept_date');
        });
    }
}
