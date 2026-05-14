<?php


namespace App\Transformers;

use App\Models\Foods;
use App\Models\FoodImage;

class DishTransformer
{
    public function transform(Foods $dish , $short = false, $withImages = false)
    {
        if($withImages){
            $imgs = $dish->images;
            $imgTrans = new DishImageTransformer();
            $images = $imgTrans->collect($imgs , $withImages);
        }
        else{
            $images = [];
        }



        $foodCatTrans = new FoodCategoryTransformer();
        $regionTrans = new RegionTransformer();
        $userTrans = new UserTransformer();
        $chefTrans = new ChefTransformer();

        $details = [
            "id" => $dish->id,
            "chef" => $chefTrans->transform($dish->chef),
            "name" => $dish->name,
            "price" => $dish->price,
            "price_f" => format_money($dish->price),
            "description" => $dish->description,
            "status" => $dish->getStatus(),
            "images_count" => $dish->images->count(),
            "default_image" => $dish->defaultImage(),
            "images" => $images,
            "intStatus" => $dish->status,
            "delivery_time" => $dish->delivery_time,
            "delivery_time_f" => getDeliveryTimes($dish->delivery_time),
            "detail_url" => $dish->getDishDetailsRoute()
        ];

        if($short){
            $more = [];
        }
        else{
            $more = [
                "region" => $regionTrans->transform($dish->region),
                "category" => $foodCatTrans->transform($dish->category),
                "orders_count" => 0,
             ];
        }


         return array_merge($details , $more);

    }

    public function collect($collection ,$short = false, $withImages = false)
    {
        $transformer = new DishTransformer();
        return collect($collection)->map(function ($model) use ($transformer ,$short, $withImages) {
            return $transformer->transform($model ,$short, $withImages);
        });
    }

}
