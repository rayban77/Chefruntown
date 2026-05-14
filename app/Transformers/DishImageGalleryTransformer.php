<?php


namespace App\Transformers;

use App\Models\FoodImageGallery;

class DishImageGalleryTransformer
{
    public function transform(FoodImageGallery $foodImageGallery)
    {
         return [
            "id" =>$foodImageGallery->id,
            "category_id" =>$foodImageGallery->food_image_category_id,
            "category_name" => optional($foodImageGallery->category)->name,
            "image" =>$foodImageGallery->getImage(),
         ];
    }

    public function collect($collection)
    {
        $transformer = new DishImageGalleryTransformer();
        return collect($collection)->map(function ($model) use ($transformer) {
            return $transformer->transform($model);
        });
    }

    public function collect_pagination($pagination)
   {
      $all_pg_data = $pagination->toArray();
      $transformer = new DishImageGalleryTransformer();
      $data = collect($pagination->getCollection())->map(function ($model) use ($transformer) {
         return $transformer->transform($model);
      });

      unset($all_pg_data['data']); // remove old data mapping

      $buildRes['paginated_meta'] = $all_pg_data;
      $buildRes['data'] = $data;

      return $buildRes;
   }

}
