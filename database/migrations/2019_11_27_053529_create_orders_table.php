<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            CREATE TABLE `orders` (
                `id` char(36) NOT NULL,
                `bar_number` varchar(255) NOT NULL DEFAULT '',
                `product_id` char(36) NOT NULL,
                `post_type` varchar(255) NOT NULL DEFAULT '',
                `sub_type` varchar(255) NOT NULL DEFAULT '',
                `post_id` char(36) DEFAULT NULL,
                `year` year(4) DEFAULT NULL,
                `amount` decimal(8,2) NOT NULL DEFAULT 0.00,
                `status` int(11) NOT NULL DEFAULT 0,
                `url` varchar(255) NOT NULL DEFAULT '',
                `method` tinyint(1) NOT NULL DEFAULT 0,
                `approved_by` int(11) NOT NULL DEFAULT 0,
                `notes` varchar(255) NOT NULL DEFAULT '',
                `delivery` varchar(255) NOT NULL DEFAULT '',
                `desc` longtext NULL DEFAULT NULL,
                `meta` longtext NULL DEFAULT NULL,
                `date_paid` date DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT NULL,
                `updated_at` timestamp NULL DEFAULT NULL,
                `serial_number` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
                `cert_number` varchar(255) NOT NULL DEFAULT '',
                PRIMARY KEY (`product_id`,`serial_number`)
            ) COMMENT='' ENGINE='MyISAM';
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
