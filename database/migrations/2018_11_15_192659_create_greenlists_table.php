<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGreenlistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('greenlists', function (Blueprint $table) {
            $table->increments('id');
            $table->string('bar_number')->default('');
            $table->string('name')->default('');
            $table->string('title')->default('');
            $table->string('first_name')->default('');
            $table->string('last_name')->default('');
            $table->string('year_of_call')->default('');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('greenlists');
    }
}
