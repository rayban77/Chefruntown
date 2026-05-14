<?php


namespace App\Transformers;

use App\Models\FoodImageGallery;

class DishImageCategoryTransformer
{
    public function transform(FoodImageGallery $foodImageGallery)
    {
         return [
            "id" =>$foodImageGallery->id,
            "name" =>$foodImageGallery->name,
            "status" =>$foodImageGallery->getStatus(),
         ];
    }

    public function collect($collection)
    {
        $transformer = new DishImageCategoryTransformer();
        return collect($collection)->map(function ($model) use ($transformer) {
            return $transformer->transform($model);
        });
    }

}
