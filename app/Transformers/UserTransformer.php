<?php


namespace App\Transformers;

use App\Models\User;

class UserTransformer
{
    public function transform(User $user)
    {
         return [
            "id" => $user->id,
            "fname" => $user->fname,
            "lname" => $user->lname,
            "fullname" => $user->getFullName(),
            "display_nname" => $user->getFullName(),
            "image" => $user->getImage(),
            "status" => $user->getStatus(),
         ];
    }

    public function collect($collection)
    {
        $transformer = new UserTransformer();
        return collect($collection)->map(function ($model) use ($transformer) {
            return $transformer->transform($model);
        });
    }

}
