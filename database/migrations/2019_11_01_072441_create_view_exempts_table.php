<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewExemptsTable extends Migration
{
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_exempts AS
            SELECT exempts.id, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, exempts.bar_number as bar_number, exempts.created_at, exempts.updated_at
            FROM `exempts`
            LEFT JOIN white_lists ON exempts.bar_number = white_lists.bar_number
        ");
    }

    public function down()
    {
        Schema::dropIfExists('view_exempts');
    }
}
