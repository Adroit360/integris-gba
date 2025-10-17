<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewOldChambersTable extends Migration
{
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_old_chambers AS
            SELECT e_chambers_copy.id, e_chambers_copy.id as uuid, e_chambers_copy.name, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, e_chambers_copy.bar_number, IF(status = 1, 'Paid', 'Pending') as status, e_chambers_copy.type, e_chambers_copy.amount, cert_number, e_chambers_copy.created_at, e_chambers_copy.updated_at as date_paid
            FROM `e_chambers_copy`
            LEFT JOIN white_lists ON e_chambers_copy.bar_number = white_lists.bar_number
        ");
    }

    public function down()
    {
        //
    }
}
