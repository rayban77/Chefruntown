<?php


namespace App\Transformers;


use App\Models\Region;

class RegionTransformer
{
    public function transform(Region $region , $withFoodCategories = false , $withDishes = false)
    {

        if($withFoodCategories){
            $cats = $region->food_categories;
            $catsTrans = new FoodCategoryTransformer();
            $categories = $catsTrans->collect($cats , $withDishes);
        }
        else{
            $categories = [];
        }

         return [
            "id" => $region->id,
            "name" => $region->name,
            "image" => $region->getImage(),
            "status" => $region->getStatus(),
            'food_categories' => $categories,
         ];
    }

    public function collect($collection , $withFoodCategories = false , $withDishes = false)
    {
        $transformer = new RegionTransformer ();
        return collect($collection)->map(function ($model) use ($transformer , $withFoodCategories , $withDishes) {
            return $transformer->transform($model , $withFoodCategories, $withDishes);
        });
    }

}
