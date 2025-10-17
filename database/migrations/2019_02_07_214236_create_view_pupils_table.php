<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewPupilsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_pupils AS
            SELECT pupils.id, pupils.id as uuid, CONCAT(w.last_name, ', ', w.first_name) as full_name, pupils.bar_number as bar_number, CONCAT(white_lists.first_name, white_lists.last_name, ' (', white_lists.bar_number, ')') as senior, pupils.chamber_name, pupils.chamber_num, regions.name as region, cert_number, pupils.created_at, pupils.updated_at, start_date, end_date, accept_date, users.phone, p_statuses.name as pupilage_status, IF(paid = 1, 'Paid', 'Pending') as paid
            FROM `pupils`
            LEFT JOIN users ON pupils.user_id = users.id
            LEFT JOIN white_lists ON pupils.s_bar_number = white_lists.bar_number
            LEFT JOIN white_lists w ON pupils.bar_number = w.bar_number
            LEFT JOIN p_statuses ON pupils.status = p_statuses.id
            LEFT JOIN regions ON pupils.region = regions.id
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
