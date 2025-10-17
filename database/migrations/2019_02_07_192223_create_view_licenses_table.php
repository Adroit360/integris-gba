<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewLicensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_licenses AS
            SELECT licenses.id, licenses.id as uuid, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, users.bar_number as bar_number, users.chamber_name as chambers, 250 as amount, IF(status = 1, 'Paid', 'Pending') as status, cert_number, licenses.created_at, licenses.updated_at as date_paid
            FROM `licenses`
            LEFT JOIN users ON licenses.user_id = users.id
            LEFT JOIN white_lists ON users.bar_number = white_lists.bar_number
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
