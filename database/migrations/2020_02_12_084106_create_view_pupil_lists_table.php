<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewPupilListsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_pupil_lists AS
            SELECT pupil_lists.id, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, pupil_lists.bar_number as bar_number, pupil_lists.created_at, pupil_lists.updated_at
            FROM `pupil_lists`
            LEFT JOIN white_lists ON pupil_lists.bar_number = white_lists.bar_number
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('view_pupil_lists');
    }
}
