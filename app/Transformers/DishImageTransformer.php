<?php


namespace App\Transformers;

use App\Models\FoodImage;

class DishImageTransformer
{
    public function transform(FoodImage $foodImage)
    {
         return [
            "id" => $foodImage->id,
            "food_id" => $foodImage->food_id,
            "image" => $foodImage->getImage(),
            "status" => $foodImage->getStatus(),
            "selected" => $foodImage->selected,
         ];
    }

    public function collect($collection)
    {
        $transformer = new DishImageTransformer();
        return collect($collection)->map(function ($model) use ($transformer) {
            return $transformer->transform($model);
        });
    }

}
