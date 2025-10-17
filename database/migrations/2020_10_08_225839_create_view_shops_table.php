<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewShopsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_shops AS
            SELECT orders.id,
                orders.id as uuid,
                CONCAT(white_lists.last_name, ', ', white_lists.first_name) as name,
                orders.desc as items,
                orders.bar_number,
                orders.product_id,
                orders.amount,
                IF(orders.status = 1, 'Paid', 'Pending') as status,
                IF(orders.status = 1, IF(method = 1, 'Electronic', 'Manual') , '') as method,
                orders.notes,
                orders.date_paid,
                CONCAT(w.last_name, ', ', w.first_name) as approved_by,
                orders.created_at,
                orders.updated_at
            FROM `orders`
            LEFT JOIN white_lists ON orders.bar_number = white_lists.bar_number
            LEFT JOIN white_lists w ON orders.approved_by = w.bar_number
            WHERE orders.post_type = 'Shop'
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('view_shops');
    }
}
