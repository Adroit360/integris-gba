<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChambersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chambers', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('serial_number')->default(0);
            $table->integer('user_id')->default(0);
            $table->string('bar_number')->default('');
            $table->string('name')->default('');
            $table->string('type')->default('');
            $table->string('reg_num')->default('');
            $table->string('vat_num')->default('');
            $table->string('ssnit_num')->default('');
            $table->string('postal_add')->default('');
            $table->string('address')->default('');
            $table->string('telephone')->default('');
            $table->string('fax')->default('');
            $table->string('email')->default('');
            $table->string('heads')->default('');
            $table->string('juniors')->default('');
            $table->integer('staff_num')->default(0);
            $table->integer('clerks_num')->default(0);
            $table->integer('accounts_part')->default(0);
            $table->integer('accounts_full')->default(0);
            $table->json('practice_areas')->nullable();
            $table->string('equipments')->default('');
            $table->string('url')->default('');
            $table->integer('status')->default(0);
            $table->string('cert_number')->default('');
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
        Schema::dropIfExists('chambers');
    }
}
