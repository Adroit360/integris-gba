<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewTransactionsTable extends Migration
{
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_transactions AS
            SELECT id, id as uuid, name, FORMAT(amount, 2) as amount, description, created_at, updated_at
            FROM `transactions`
        ");
    }

    public function down()
    {
        //
    }
}
