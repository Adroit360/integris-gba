<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dues', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('user_id')->default(0);
            $table->integer('serial_number')->default(0);
            $table->string('bar_number')->default('');
            $table->uuid('transaction_id')->default(0);
            $table->decimal('amount', 8, 2)->default(0);
            $table->integer('status')->default(0);
            $table->string('url')->default('');
            $table->integer('approved_by')->default(0);
            $table->string('notes')->default('');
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
        Schema::dropIfExists('dues');
    }
}
