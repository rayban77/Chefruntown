<?php

use App\Models\FoodCategory;
use App\Models\Region;
use Illuminate\Database\Seeder;

class FoodCategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        FoodCategory::create([
            "region_id" => Region::first()->id,
            "name" => "Rice",
            "description" => "Description of this category",
            "image" => "no.png",
            "lowest_price" => 100,
            "highest_price" => 10000,
            "status" => 1,
        ]);
    }
}
