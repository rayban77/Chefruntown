<?php


namespace App\Transformers;

use App\Models\FoodCategory;

class FoodCategoryTransformer
{
    public function transform(FoodCategory $foodCategory , $withDishes = false)
    {
        if($withDishes){
            $dishes = $foodCategory->dishes;
        }
        else{
            $dishes = [];
        }
         return [
            "id" => $foodCategory->id,
            "region_id" => $foodCategory->region_id,
            "name" => $foodCategory->name,
            "description" => $foodCategory->description,
            "image" => $foodCategory->getImage(),
            "lowest_price" => format_money($foodCategory->lowest_price),
            "highest_price" => format_money($foodCategory->highest_price),
            "lowest" => $foodCategory->lowest_price,
            "highest" => $foodCategory->highest_price,
            "status" => $foodCategory->getStatus(),
            'dishes' => $dishes,
         ];
    }

    public function collect($collection , $withDishes = false)
    {
        $transformer = new FoodCategoryTransformer();
        return collect($collection)->map(function ($model) use ($transformer , $withDishes) {
            return $transformer->transform($model , $withDishes);
        });
    }

}
