<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDateToWhiteListsTable extends Migration
{
    public function up()
    {
        Schema::table('white_lists', function (Blueprint $table) {
            $table->date('date_of_call')->nullable();
        });
        \DB::statement("
            ALTER TABLE white_lists
            ADD age INT AS(Date_format( From_Days( To_Days(Curdate()) - To_Days(date_of_call) ), '%Y' ));
        ");
    }

    public function down()
    {
        Schema::table('white_lists', function (Blueprint $table) {
            $table->dropColumn(['date_of_call', 'age']);
        });
    }
}
