<?php

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
    	$faker = Faker::create();
        // $this->call(UsersTableSeeder::class);
        for ($i=0; $i < 100; $i++) {
        	$user = new User();
            $user->title                  =     $faker->title;
            $user->last_name              =     $faker->lastName;
            $user->first_name             =     $faker->firstName;
            $user->previous_name          =     '';
            $user->date_of_birth          =     $faker->dateTimeThisCentury->format('Y-m-d');
            $user->gender                 =     $faker->randomElement(honorifics());
            $user->enrolment_date         =     $faker->dateTimeThisCentury->format('Y-m-d');
            $user->chamber_name           =     $faker->company;
            $user->chamber_address        =     $faker->streetAddress;
            // $user->academic_q          =     
            $user->phone                  =     $faker->e164PhoneNumber;
            $user->phone_sec              =     $faker->e164PhoneNumber;
            // $user->practice_areas      =     
            // $user->practice_regions    =     
            $user->email                  =     $faker->freeEmail;
            $user->username               =     $faker->userName;
            $user->bar_number             =     $faker->numberBetween(1000, 7000);
            $user->password               =     bcrypt('password');
            $user->save();
        }
    }
}
