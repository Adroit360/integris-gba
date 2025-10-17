<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAllViews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("
            CREATE OR REPLACE VIEW view_payments AS
                SELECT dues.id, users.bar_number as bar_number, CONCAT(users.last_name, ', ', users.first_name) as full_name, users.chamber_name as chambers, amount, dues.created_at, dues.updated_at, 'dues' as type, CONCAT(u.last_name, ', ', u.first_name) as approved_by, notes
                FROM `dues`
                LEFT JOIN users ON dues.user_id = users.id
                LEFT JOIN users u ON u.id = dues.approved_by WHERE status=1

                UNION ALL
                
                SELECT licenses.id as id, users.bar_number as bar_number, CONCAT(users.last_name, ', ', users.first_name) as full_name, users.chamber_name as chambers, 250 as amount, licenses.created_at, licenses.updated_at, 'license' as type, CONCAT(u.last_name, ', ', u.first_name) as approved_by, notes
                FROM licenses
                LEFT JOIN users ON licenses.user_id = users.id
                LEFT JOIN users u ON u.id = licenses.approved_by WHERE status=1

                UNION ALL
                
                SELECT e_chambers.id as id, users.bar_number as bar_number, CONCAT(users.last_name, ', ', users.first_name) as full_name, users.chamber_name as chambers, 250 as amount, e_chambers.created_at, e_chambers.updated_at, 'chambers/ld' as type, CONCAT(u.last_name, ', ', u.first_name) as approved_by, notes
                FROM e_chambers
                LEFT JOIN users ON e_chambers.user_id = users.id
                LEFT JOIN users u ON u.id = e_chambers.approved_by WHERE status=1
            ;

            

            CREATE OR REPLACE VIEW view_dues AS
                SELECT dues.id, dues.id as uuid, CONCAT(white_lists.last_name, ', ', white_lists.first_name) as full_name, users.bar_number as bar_number, white_lists.age, users.chamber_name as chambers, amount, IF(status = 1, 'Paid', 'Pending') as status, CONCAT(u.last_name, ', ', u.first_name) as approved_by, notes, dues.created_at, dues.updated_at as date_paid
                FROM `dues`
                LEFT JOIN users ON dues.user_id = users.id
                LEFT JOIN white_lists ON dues.bar_number = white_lists.bar_number
                LEFT JOIN users u ON u.id = dues.approved_by
            ;

            

            CREATE OR REPLACE VIEW view_licenses AS
                SELECT licenses.id, licenses.id as uuid, CONCAT(users.last_name, ', ', users.first_name) as full_name, users.bar_number as bar_number, users.chamber_name as chambers, 250 as amount, IF(status = 1, 'Paid', 'Pending') as status, cert_number, licenses.created_at, licenses.updated_at as date_paid
                FROM `licenses`
                LEFT JOIN users ON licenses.user_id = users.id
            ;

            

            CREATE OR REPLACE VIEW view_pupils AS
                SELECT pupils.id, CONCAT(users.last_name, ', ', users.first_name) as full_name, users.bar_number as bar_number, CONCAT(white_lists.first_name, white_lists.last_name, ' (', white_lists.bar_number, ')') as senior, pupils.chamber_name, pupils.chamber_num, cert_number, pupils.created_at, pupils.updated_at, start_date, end_date, users.phone, p_statuses.name as pupilage_status, IF(paid = 1, 'Paid', 'Pending') as paid
                FROM `pupils`
                LEFT JOIN users ON pupils.user_id = users.id
                LEFT JOIN white_lists ON pupils.s_bar_number = white_lists.bar_number
                LEFT JOIN p_statuses ON pupils.status = p_statuses.id
            ;

            

            CREATE OR REPLACE VIEW view_users AS
                SELECT users.id, users.username, CONCAT(users.last_name, ', ', users.first_name) as full_name, users.bar_number as bar_number, users.chamber_name, IF(dues.status = 1, 'Paid', 'Pending') as dues_status, IF(licenses.status = 1, 'Paid', 'Pending') as license_status, p_statuses.name as pupil_status, users.gender, users.date_of_birth, users.created_at, users.updated_at, users.phone
                FROM `users`
                LEFT JOIN dues ON users.id = dues.user_id
                LEFT JOIN licenses ON users.id = licenses.user_id
                LEFT JOIN pupils ON users.id = pupils.user_id
                LEFT JOIN p_statuses ON pupils.status = p_statuses.id
            ;

            

            CREATE OR REPLACE VIEW view_admins AS
                SELECT users.id, users.id as uuid, CONCAT(users.last_name, ', ', users.first_name) as full_name, roles.name as role, users.created_at, users.updated_at
                FROM `users`
                LEFT JOIN roles ON users.role_id = roles.id WHERE role_id > 0
            ;

            

            CREATE OR REPLACE VIEW view_admins AS
                SELECT users.id, users.id as uuid, CONCAT(users.last_name, ', ', users.first_name) as full_name, roles.name as role, users.created_at, users.updated_at
                FROM `users`
                LEFT JOIN roles ON users.role_id = roles.id WHERE role_id > 0
            ;

            

            CREATE OR REPLACE VIEW view_admins AS
                SELECT users.id, users.id as uuid, CONCAT(users.last_name, ', ', users.first_name) as full_name, roles.name as role, users.created_at, users.updated_at
                FROM `users`
                LEFT JOIN roles ON users.role_id = roles.id WHERE role_id > 0
            ;

            

            CREATE OR REPLACE VIEW view_transactions AS
                SELECT id, id as uuid, name, FORMAT(amount, 2) as amount, description, created_at, updated_at
                FROM `transactions`
            ;

            

            CREATE OR REPLACE VIEW view_e_chambers AS
                SELECT e_chambers.id, e_chambers.id as uuid, e_chambers.name as chambers, /* CONCAT(white_lists.last_name, ', ', white_lists.first_name) as head, */ CONCAT(users.last_name, ', ', users.first_name) as created_by, users.bar_number as bar_number, IF(status = 1, 'Paid', chamber_statuses.name) as status, e_chambers.amount, e_chambers.add_amount, e_chambers.add_amount_details as details, e_chambers.amount + e_chambers.add_amount as total, e_chambers.telephone, CONCAT(e_chambers.type, ' - ', IF(e_chambers.renewal = 1, 'renewal', 'new')) as type,cert_number, e_chambers.created_at, e_chambers.updated_at, e_chambers.created_at as creation, heads as members, juniors, CONCAT(u.last_name, ', ', u.first_name) as glc_approver, CONCAT(m.last_name, ', ', m.first_name) as manual_pay, e_chambers.notes
                FROM `e_chambers`
                LEFT JOIN users ON e_chambers.user_id = users.id
                -- LEFT JOIN white_lists ON e_chambers.head = white_lists.bar_number
                LEFT JOIN users u ON u.id = e_chambers.glc_approver
                LEFT JOIN users m ON m.id = e_chambers.approved_by
                LEFT JOIN chamber_statuses ON e_chambers.stage = chamber_statuses.id
            ;



            CREATE OR REPLACE VIEW view_good_standings AS
                SELECT users.id, users.id as uuid, CONCAT(users.last_name, ', ', users.first_name) as full_name, users.bar_number as bar_number, users.chamber_name as chambers, licenses.cert_number as license, users.created_at, users.updated_at
                FROM `users`
                LEFT JOIN dues ON dues.user_id = users.id
                LEFT JOIN licenses ON licenses.user_id = users.id WHERE dues.status = 1 AND licenses.status = 1
            ;



            CREATE OR REPLACE VIEW view_pupil_pays AS
                SELECT pupils.id, pupils.id as uuid, CONCAT(users.last_name, ', ', users.first_name) as full_name, users.bar_number as bar_number, users.chamber_name as chambers, 50 as amount, IF(paid = 1, 'Paid', 'Pending') as status, pupils.created_at, pupils.updated_at as date_paid
                FROM `pupils`
                LEFT JOIN users ON pupils.user_id = users.id
            ;



            CREATE OR REPLACE VIEW view_confs AS
                SELECT
                    conf_pays.id,
                    conf_pays.id as uuid,
                    CONCAT(users.last_name, ', ', users.first_name) as full_name,
                    conf_pays.bar_number,
                    conferences.title as conference,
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
            ;

            
        ");
    }
}