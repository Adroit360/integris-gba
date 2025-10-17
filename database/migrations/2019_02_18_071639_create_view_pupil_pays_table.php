<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewPupilPaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_pupil_pays AS
            SELECT pupils.id, pupils.id as uuid, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, users.bar_number as bar_number, users.chamber_name as chambers, 50 as amount, IF(paid = 1, 'Paid', 'Pending') as status, pupils.created_at, pupils.updated_at as date_paid
            FROM `pupils`
            LEFT JOIN users ON pupils.user_id = users.id
            LEFT JOIN white_lists ON pupils.bar_number = white_lists.bar_number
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
