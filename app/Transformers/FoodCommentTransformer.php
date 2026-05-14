<?php


namespace App\Transformers;

use App\Models\FoodComment;
use App\Models\Foods;
use App\Models\FoodImage;

class FoodCommentTransformer
{
    public function transform(FoodComment $comment)
    {
        $userTrans = new UserTransformer();

        return [
            "id" => $comment->id,
            "user" =>  !empty($comment->parent) ? $userTrans->transform($comment->user) : null,
            "food_id" => $comment->food_id,
            "comment" => $comment->comment,
            "parent" => !empty($comment->parent) ? $this->transform($comment->parent) : null,
            "status" => $comment->getStatus(),
            "intStatus" => $comment->status,
            "created_at" => $comment->created_at
        ];

    }

    public function collect($collection)
    {
        $transformer = new FoodCommentTransformer();
        return collect($collection)->map(function ($model) use ($transformer) {
            return $transformer->transform($model);
        });
    }

}
