<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewDuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_dues AS
            SELECT dues.id, 
                dues.id as uuid,
                CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, 
                users.bar_number as bar_number, 
                users.chamber_name as chambers, 
                amount, 
                IF(status = 1, 'Paid', 'Pending') as status, 
                CONCAT(w.last_name, ', ', w.first_name) as approved_by,
                notes, 
                dues.created_at, 
                dues.updated_at as date_paid
            FROM `dues`
            LEFT JOIN users ON dues.user_id = users.id
            LEFT JOIN white_lists ON dues.bar_number = white_lists.bar_number
            LEFT JOIN white_lists w ON dues.approved_by = w.bar_number AND dues.approved_by != 0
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