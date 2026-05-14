<?php


namespace App\Transformers;

use App\Models\Chef;

class ChefTransformer
{
    public function transform(Chef $model)
    {
         return [
            "id" => $model->id,
            "fname" => $model->user->fname,
            "lname" => $model->user->lname,
            "fullname" => $model->getFullName(),
            "display_name" => $model->getDisplayName(),
            "image" => $model->getDisplayImage(),
            "status" => $model->getStatus(),
            "profile_url" => $model->getResturantRoute()
         ];
    }

    public function collect($collection)
    {
        $transformer = new ChefTransformer();
        return collect($collection)->map(function ($model) use ($transformer) {
            return $transformer->transform($model);
        });
    }

}
