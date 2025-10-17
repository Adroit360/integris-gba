<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToSubProductsTable extends Migration
{
    public function up()
    {
        Schema::table('sub_products', function (Blueprint $table) {
            $table->text('details')->nullable();
        });
    }

    public function down()
    {
        Schema::table('sub_products', function (Blueprint $table) {
            $table->dropColumn('details');
        });
    }
}
