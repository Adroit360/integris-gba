<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewSubprodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_subprods AS
            SELECT sub_products.id,
                sub_products.id as uuid,
                sub_products.product_id,
                sub_products.name, 
                sub_products.amount,
                sub_products.qty,
                sub_products.created_at,
                sub_products.updated_at
            FROM `sub_products`
            LEFT JOIN products ON sub_products.product_id = products.id
            WHERE sub_products.deleted_at IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('view_subprods');
    }
}
