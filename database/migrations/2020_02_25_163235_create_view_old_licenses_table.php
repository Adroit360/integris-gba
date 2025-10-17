<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewOldLicensesTable extends Migration
{
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_old_licenses AS
            SELECT licenses_bk.id, licenses_bk.id as uuid, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, users.bar_number as bar_number, users.chamber_name as chambers, 250 as amount, IF(status = 1, 'Paid', 'Pending') as status, cert_number, licenses_bk.created_at, licenses_bk.updated_at as date_paid
            FROM `licenses_bk`
            LEFT JOIN users ON licenses_bk.user_id = users.id
            LEFT JOIN white_lists ON users.bar_number = white_lists.bar_number
        ");
    }

    public function down()
    {
        // 
    }
}
