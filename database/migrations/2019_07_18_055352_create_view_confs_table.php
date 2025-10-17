<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewConfsTable extends Migration
{
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_confs AS
            SELECT
                conf_pays.id,
                conf_pays.id as uuid,
                CONCAT(users.last_name, ', ', users.first_name) as full_name,
                conf_pays.bar_number,
                conferences.title as conference,
                conf_pays.amount,
                IF(conf_pays.status = 1, 'Paid', 'Pending') as status,
                IF(conf_pays.no_pepper = 1, 'Yes', 'No') as no_pepper,
                IF(conf_pays.no_salt = 1, 'Yes', 'No') as no_salt,
                IF(conf_pays.no_spices = 1, 'Yes', 'No') as no_spices,
                conf_pays.special_request,
                fm.name as monday,
                ft.name as tuesday,
                fw.name as wednesday,
                fth.name as thursday,
                ff.name as friday,
                tours.name as tours,
                conf_pays.created_at, conf_pays.updated_at
            FROM `conf_pays`
            LEFT JOIN users ON conf_pays.user_id = users.id
            LEFT JOIN conferences ON conf_pays.conference_id = conferences.id
            LEFT JOIN foods fm ON conf_pays.monday = fm.id
            LEFT JOIN foods ft ON conf_pays.tuesday = ft.id
            LEFT JOIN foods fw ON conf_pays.wednesday = fw.id
            LEFT JOIN foods fth ON conf_pays.thursday = fth.id
            LEFT JOIN foods ff ON conf_pays.friday = ff.id
            LEFT JOIN tours ON conf_pays.tour = tours.id
        ");
    }

    public function down()
    {
        //
    }
}