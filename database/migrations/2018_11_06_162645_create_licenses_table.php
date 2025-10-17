<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLicensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('licenses', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('serial_number')->default(1);
            $table->integer('user_id')->default(0);
            $table->string('name')->default('');
            $table->string('region')->default('');
            $table->string('address')->default('');
            $table->string('telephone')->default('');
            $table->string('email')->default('');
            $table->string('enrolment')->default('');
            $table->string('prev_solicitor')->default('');
            $table->string('chamber_name')->default('');
            $table->string('chamber_address')->default('');
            $table->string('employer_details')->default('');
            $table->string('chamber_status')->default('');
            $table->string('chamber_num')->default('');
            $table->string('tax_id')->default('');
            $table->string('misconduct')->default('');
            $table->string('employer_type')->default('');
            $table->string('code')->default('');
            $table->string('url')->default('');
            $table->boolean('status')->default(0);
            $table->integer('approved_by')->default(0);
            $table->string('notes')->default('');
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
        Schema::dropIfExists('licenses');
    }
}
