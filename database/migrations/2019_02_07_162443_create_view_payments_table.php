<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_payments AS
            SELECT dues.id, dues.bar_number as bar_number, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, users.chamber_name as chambers, amount, dues.created_at, dues.updated_at, 'dues' as type, notes
            FROM `dues`
            LEFT JOIN users ON dues.user_id = users.id
            LEFT JOIN white_lists ON dues.bar_number = white_lists.bar_number
            LEFT JOIN users u ON u.id = dues.approved_by WHERE status=1

            UNION ALL
            
            SELECT licenses.id as id, users.bar_number as bar_number, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, users.chamber_name as chambers, 250 as amount, licenses.created_at, licenses.updated_at, 'license' as type, notes
            FROM licenses
            LEFT JOIN users ON licenses.user_id = users.id
            LEFT JOIN white_lists ON licenses.bar_number = white_lists.bar_number
            LEFT JOIN users u ON u.id = licenses.approved_by WHERE status=1

            UNION ALL
            
            SELECT e_chambers.id as id, users.bar_number as bar_number, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, users.chamber_name as chambers, 250 as amount, e_chambers.created_at, e_chambers.updated_at, 'chambers/ld' as type, notes
            FROM e_chambers
            LEFT JOIN users ON e_chambers.user_id = users.id
            LEFT JOIN white_lists ON e_chambers.bar_number = white_lists.bar_number
            LEFT JOIN users u ON u.id = e_chambers.approved_by WHERE status=1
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
