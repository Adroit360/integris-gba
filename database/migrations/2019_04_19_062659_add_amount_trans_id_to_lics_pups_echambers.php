<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAmountTransIdToLicsPupsEchambers extends Migration
{
    public function up()
    {
        Schema::table('licenses', function($table) {
            $table->decimal('amount', 8, 2)->default(0);
            $table->uuid('transaction_id')->default('');
            $table->uuid('receipt_id')->default('');
        });
        Schema::table('pupils', function($table) {
            $table->decimal('amount', 8, 2)->default(0);
            $table->uuid('transaction_id')->default('');
            $table->uuid('receipt_id')->default('');
        });
        Schema::table('e_chambers', function($table) {
            $table->uuid('transaction_id')->default('');
            $table->uuid('receipt_id')->default('');
        });
        Schema::table('dues', function($table) {
            $table->uuid('receipt_id')->default('');
        });
    }

    public function down()
    {
        Schema::table('licenses', function($table) {
            $table->dropColumn('amount');
            $table->dropColumn('transaction_id');
            $table->dropColumn('receipt_id');
        });
        Schema::table('pupils', function($table) {
            $table->dropColumn('amount');
            $table->dropColumn('transaction_id');
            $table->dropColumn('receipt_id');
        });
        Schema::table('e_chambers', function($table) {
            $table->dropColumn('transaction_id');
            $table->dropColumn('receipt_id');
        });
        Schema::table('dues', function($table) {
            $table->dropColumn('receipt_id');
        });
    }
}
