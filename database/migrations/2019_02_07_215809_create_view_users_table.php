<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_users AS
            SELECT
                users.id, users.username,
                CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name,
                users.bar_number as bar_number,
                users.email,
                users.gender,
                users.date_of_birth,
                users.created_at,
                users.updated_at,
                users.phone
            FROM `users`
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