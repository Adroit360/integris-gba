<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConfPaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('conf_pays', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('user_id')->default(0);
            $table->integer('serial_number')->default(0);
            $table->string('bar_number')->default('');
            $table->uuid('conference_id')->default(0);
            $table->decimal('amount', 8, 2)->default(0);
            $table->integer('status')->default(0);
            $table->string('url')->default('');
            $table->integer('approved_by')->default(0);
            $table->string('notes')->default('');
            $table->uuid('receipt_id')->default('');
            $table->tinyInteger('monday')->default(0);
            $table->tinyInteger('tuesday')->default(0);
            $table->tinyInteger('wednesday')->default(0);
            $table->tinyInteger('thursday')->default(0);
            $table->tinyInteger('friday')->default(0);
            $table->boolean('vegetarian')->default(0);
            $table->boolean('no_pepper')->default(0);
            $table->boolean('no_salt')->default(0);
            $table->boolean('no_spices')->default(0);
            $table->text('special_request')->default('');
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
        Schema::dropIfExists('conf_pays');
    }
}