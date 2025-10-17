<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewGoodStandingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_good_standings AS

            SELECT 1 as id, full_name, bar_number, null AS created_at, null AS updated_at FROM (
                SELECT
                    CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name,
                    orders.bar_number
                FROM `orders`
                LEFT JOIN white_lists ON `orders`.`bar_number` = white_lists.bar_number
                WHERE orders.post_type = 'dues'
                AND orders.status = 1
                AND year >= IF (
                    DATE_SUB(CURDATE(), INTERVAL 1 YEAR) < CONCAT(YEAR(DATE_SUB(CURDATE(), INTERVAL 1 YEAR)), '-03-01'), YEAR(DATE_SUB(CURDATE(), INTERVAL 1 YEAR)) - 1, YEAR(DATE_SUB(CURDATE(), INTERVAL 1 YEAR))
                )

                UNION SELECT
                    CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name,
                    dues_exempts.bar_number
                FROM `dues_exempts` LEFT JOIN white_lists ON dues_exempts.bar_number = white_lists.bar_number


                UNION SELECT
                    CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name,
                    dept_exempts.bar_number
                FROM `dept_exempts` LEFT JOIN white_lists ON dept_exempts.bar_number = white_lists.bar_number

                UNION SELECT
                    CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name,
                    dlists.bar_number
                FROM `dlists` LEFT JOIN white_lists ON dlists.bar_number = white_lists.bar_number
                WHERE year >= IF (
                    DATE_SUB(CURDATE(), INTERVAL 1 YEAR) < CONCAT(YEAR(DATE_SUB(CURDATE(), INTERVAL 1 YEAR)), '-03-01'), YEAR(DATE_SUB(CURDATE(), INTERVAL 1 YEAR)) - 1, YEAR(DATE_SUB(CURDATE(), INTERVAL 1 YEAR))
                )
            ) AS view_good_standings GROUP BY bar_number, full_name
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
