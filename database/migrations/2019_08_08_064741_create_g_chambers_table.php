<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGChambersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('g_chambers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('head')->default('');
            $table->string('deputy')->default('');
            $table->tinyInteger('ctype_id')->default(0);
            $table->string('name')->default('');
            $table->string('cert_number')->default('');
            $table->string('date')->default('');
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
        Schema::dropIfExists('g_chambers');
    }
}