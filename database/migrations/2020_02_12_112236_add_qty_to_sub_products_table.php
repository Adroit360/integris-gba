<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddQtyToSubProductsTable extends Migration
{
    public function up()
    {
        Schema::table('sub_products', function (Blueprint $table) {
            $table->smallInteger('qty')->after('amount')->default(0);
        });
    }

    public function down()
    {
        Schema::table('sub_products', function (Blueprint $table) {
            $table->dropColumn('qty');
        });
    }
}
