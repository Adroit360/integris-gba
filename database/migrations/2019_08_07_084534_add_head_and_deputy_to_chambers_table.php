<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddHeadAndDeputyToChambersTable extends Migration
{
    public function up()
    {
        Schema::table('private_practices', function (Blueprint $table) {
            $table->string('head')->default('');
            $table->string('deputy')->default('');
        });

        Schema::table('legal_departments', function (Blueprint $table) {
            $table->string('head')->default('');
            $table->string('deputy')->default('');
        });
    }

    public function down()
    {
        Schema::table('private_practices', function (Blueprint $table) {
            $table->dropColumn(['head', 'deputy']);
        });

        Schema::table('legal_departments', function (Blueprint $table) {
            $table->dropColumn(['head', 'deputy']);
        });
    }
}