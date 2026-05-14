<?php

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Region::create([
            "name" => "Nigeria",
            "continent" => "Africa",
            "status" => 1,
        ]);
    }
}
