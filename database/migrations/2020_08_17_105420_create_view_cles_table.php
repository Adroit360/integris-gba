<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewClesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_cles AS
            SELECT cles.id, cles.bar_number as bar_number, CONCAT(white_lists.first_name, white_lists.last_name, ' (', white_lists.bar_number, ')') as full_name, cles.hours, cles.created_at, cles.updated_at
            FROM `cles`
            LEFT JOIN white_lists ON cles.bar_number = white_lists.bar_number
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
