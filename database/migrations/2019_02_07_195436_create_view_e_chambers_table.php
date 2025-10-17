<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewEChambersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_e_chambers AS
            SELECT e_chambers.id,
                e_chambers.id as uuid, 
                e_chambers.name as chambers,
                e_chambers.cert_number,
                e_chambers.address,
                CONCAT(white_lists.last_name, ', ', white_lists.first_name, ' - ', white_lists.bar_number) as head,
                CONCAT(white.last_name, ', ', white.first_name, ' - ', white.bar_number) as head_2,
                e_chambers.telephone,
                e_chambers.type,
                e_chambers.exp_date,
                IF(e_chambers.renewal = 1, 'Renewal', 'New Application') as renewal,
                e_chambers.created_at,
                e_chambers.updated_at,
                CONCAT(w.last_name, ', ', w.first_name) as glc_approver, 
                e_chambers.notes,
                members,
                juniors as pupils
            FROM `e_chambers`
            LEFT JOIN white_lists ON e_chambers.head = white_lists.bar_number
            LEFT JOIN white_lists white ON e_chambers.deputy = white.bar_number
            LEFT JOIN white_lists w ON e_chambers.glc_approver = w.bar_number
            WHERE e_chambers.deleted_at IS NULL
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
