<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewConfRegsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_conf_regs AS
            SELECT orders.id,
                orders.id as uuid,
                orders.product_id,
                products.name as transaction,
                CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name,
                orders.bar_number,
                YEAR(white_lists.date_of_call) as YOC,
                (select name from e_chambers where json_search(json_keys(json_extract(members, '$.members')), 'one', orders.bar_number) is not null or json_search(json_keys(json_extract(juniors, '$.juniors')), 'one', orders.bar_number) is not null LIMIT 1) as chambers,
                (SELECT tours.name FROM tours WHERE tours.id = JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.tour')) limit 1) as tour,
                JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.delivery')) as delivery,
                (SELECT sub.name
                    FROM orders horder
                    LEFT JOIN sub_products sub ON horder.post_id = sub.id
                    WHERE horder.product_id = orders.product_id
                        AND post_type = 'hotel'
                        AND status = 1
                        AND bar_number = orders.bar_number
                    limit 1
                ) as hotel,
                (SELECT foods.name FROM foods WHERE foods.id = JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.food.monday')) limit 1) as monday,
                (SELECT foods.name FROM foods WHERE foods.id = JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.food.tuesday')) limit 1) as tuesday,
                (SELECT foods.name FROM foods WHERE foods.id = JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.food.wednesday')) limit 1) as wednesday,
                (SELECT foods.name FROM foods WHERE foods.id = JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.food.thursday')) limit 1) as thursday,
                (SELECT foods.name FROM foods WHERE foods.id = JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.food.friday')) limit 1) as friday,
                IF (JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.diet.vegetarian')) = 1, 'Yes', 'No') as vegetarian,
                IF (JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.diet.no_pepper')) = 1, 'Yes', 'No') as no_pepper,
                IF (JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.diet.no_salt')) = 1, 'Yes', 'No') as no_salt,
                IF (JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.diet.no_spices')) = 1, 'Yes', 'No') as no_spices,
                JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.special')) as special,
                JSON_UNQUOTE(JSON_EXTRACT(co.meta, '$.transport')) as transport,
                IF (flight.status = 1, flight.arrival, '') as arrival,
                IF (flight.status = 1, flight.departure, '') as departure,
                orders.created_at,
                orders.updated_at
            FROM `orders`
            LEFT JOIN products ON orders.product_id = products.id
            LEFT JOIN white_lists USING (bar_number)
            LEFT JOIN conf_options co USING (bar_number, product_id)
            LEFT JOIN flight_bookings flight USING (bar_number, product_id)
            WHERE orders.post_type = 'conference'
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('view_conf_regs');
    }
}
