<?php


namespace App\Transformers;

use App\Models\FoodComment;
use App\Models\Foods;
use App\Models\FoodImage;
use App\Models\FoodReview;

class FoodReviewTransformer
{
    public function transform(FoodReview $review)
    {
        $userTrans = new UserTransformer();

        return [
            "id" => $review->id,
            "user" =>  !empty($review->parent) ? $userTrans->transform($review->user) : null,
            "food_id" => $review->food_id,
            "rating" => $review->rating,
            "comment" => $review->comment,
            "status" => $review->getStatus(),
            "intStatus" => $review->status,
            "created_at" => $review->created_at
        ];

    }

    public function collect($collection)
    {
        $transformer = new FoodReviewTransformer();
        return collect($collection)->map(function ($model) use ($transformer) {
            return $transformer->transform($model);
        });
    }

}
