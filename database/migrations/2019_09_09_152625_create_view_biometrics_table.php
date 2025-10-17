<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewBiometricsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_biometrics AS
            SELECT biometrics.id, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, biometrics.bar_number as bar_number, IF(biometrics.status = 1, 'Paid', 'Pending') as status, schedules.day_time as schedule, biometrics.amount, biometrics.created_at, biometrics.updated_at
            FROM `biometrics`
            LEFT JOIN white_lists ON biometrics.bar_number = white_lists.bar_number
            LEFT JOIN schedules ON biometrics.schedule_id = schedules.id
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('view_biometrics');
    }
}
