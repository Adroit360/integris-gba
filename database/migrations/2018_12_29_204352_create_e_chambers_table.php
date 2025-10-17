<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEChambersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('e_chambers', function (Blueprint $table) {
            $table->uuid('id');
            $table->integer('serial_number')->default(0);
            $table->decimal('amount', 8, 2)->default(0);
            $table->decimal('add_amount', 8, 2)->default(0);
            $table->string('add_amount_details')->default('');
            $table->integer('user_id')->default(0);
            $table->string('bar_number')->default('');
            $table->string('name')->default('');
            $table->string('type')->default('');
            $table->string('reg_num')->default('');
            $table->string('vat_num')->default('');
            $table->string('tin_num')->default('');
            $table->string('ghpost')->default('');
            $table->string('ssnit_num')->default('');
            $table->string('postal_add')->default('');
            $table->string('address')->default('');
            $table->string('telephone')->default('');
            $table->string('fax')->default('');
            $table->string('email')->default('');
            $table->string('head')->default('');
            $table->json('heads')->nullable();
            $table->json('juniors')->nullable();
            $table->integer('staff_num')->default(0);
            $table->integer('clerks_num')->default(0);
            $table->integer('accounts_part')->default(0);
            $table->integer('accounts_full')->default(0);
            $table->json('practice_areas')->nullable();
            $table->json('files')->nullable();
            $table->json('reports')->nullable();
            $table->string('equipments')->default('');
            $table->string('url')->default('');
            $table->integer('status')->default(0);
            $table->date('inspect_date')->nullable();
            $table->date('rejected')->nullable();
            $table->text('rejected_note')->default('');
            $table->integer('stage')->default(0);
            $table->string('approved_by')->default('');
            $table->integer('renewal')->default(0);
            $table->string('cert_number')->default('');
            $table->string('report')->default('');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('e_chambers');
    }
}
