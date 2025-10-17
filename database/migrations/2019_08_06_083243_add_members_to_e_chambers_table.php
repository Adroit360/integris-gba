<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMembersToEChambersTable extends Migration
{
    public function up()
    {
        Schema::table('e_chambers', function (Blueprint $table) {
            $table->json('members')->nullable();
            $table->json('ch_juniors')->nullable();
        });
    }

    public function down()
    {
        Schema::table('e_chambers', function (Blueprint $table) {
            $table->dropColumn(['members', 'ch_juniors']);
        });
    }
}