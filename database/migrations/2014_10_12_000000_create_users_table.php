<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username')->unique();
            $table->string('bar_number')->default('');
            $table->string('email')->unique();
            $table->string('date_of_birth')->nullable();
            $table->string('gender')->default('');
            $table->string('tin')->default('');
            $table->string('chamber_name')->default('');
            $table->string('chamber_address')->default('');
            $table->string('avatar')->default('default.jpg');
            $table->string('academic_q')->default('');
            $table->string('phone')->default('');
            $table->string('phone_sec')->default('');
            $table->smallInteger('p_region')->default(0);
            $table->json('practice_areas')->nullable();
            $table->json('practice_regions')->nullable();
            $table->integer('role_id')->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
