<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePupilsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pupils', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('user_id')->default(0);
            $table->string('bar_number')->default('');
            $table->string('s_bar_number')->default('');
            $table->string('chamber_num')->default('');
            $table->string('chamber_name')->default('');
            $table->string('cert_number')->default('');
            $table->string('url')->default('');
            $table->string('start_date')->default('');
            $table->integer('region')->default(0);
            $table->string('end_date')->default('');
            $table->integer('status')->default(0);
            $table->integer('paid')->default(0);
            $table->integer('serial_number')->default(0);
            $table->timestamps();
            $table->primary('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pupils');
    }
}
