<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBiometricsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('biometrics', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->default(0);
            $table->string('bar_number')->default('');
            $table->tinyInteger('schedule_id')->default(0);
            $table->tinyInteger('status')->default(0);
            $table->decimal('amount', 8, 2)->default(0);
            $table->string('url')->default('');
            $table->integer('approved_by')->default(0);
            $table->string('notes')->default('');
            $table->uuid('receipt_id')->default('');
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
        Schema::dropIfExists('biometrics');
    }
}