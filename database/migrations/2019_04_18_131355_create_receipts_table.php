<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('name')->default('');
            $table->string('email')->default('');
            $table->string('address')->default('');
            $table->integer('user_id')->default(0);
            $table->string('title')->default('');
            $table->string('phone')->default('');
            $table->integer('serial_number')->default(0);
            $table->json('meta')->nullable();
            $table->json('details')->nullable();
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
        Schema::dropIfExists('receipts');
    }
}
