<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewAdminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_admins AS
            SELECT users.id, users.id as uuid, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, roles.name as role, users.created_at, users.updated_at
            FROM `users`
            LEFT JOIN white_lists ON users.bar_number = white_lists.bar_number
            LEFT JOIN roles ON users.role_id = roles.id WHERE role_id > 0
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
