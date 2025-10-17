<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateManualDuesTable extends Migration
{
    public function up()
    {
        Schema::create('manual_dues', function (Blueprint $table) {
            $table->increments('id');
            $table->string('bar_number')->default('');
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('manual_dues');
    }
}