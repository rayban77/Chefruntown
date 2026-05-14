<?php

use App\Models\Chef;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChefTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Chef::create([
            "user_id" => User::first()->id,
            "admin_id" => User::first()->id,
            "photo" => "",
            "display_name" => null,
            "display_photo" => null,
            "id_card" => time(),
            "dob" => today(),
            "phone" => '08087541225',
            "kitchen_address" => "Lekki , Lagos",
            "country_id" => Country::where("name" , "Nigeria")->first()->id ?? 0,
            "state_id" => State::where("name" , "Lagos")->first()->id ?? 0,
        ]);
    }
}
