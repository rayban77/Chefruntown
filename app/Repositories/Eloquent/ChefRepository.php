<?php

namespace App\Repositories\Eloquent;
use App\Models\Chef;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\ChefRepositoryInterface;

class ChefRepository extends BaseRepository implements ChefRepositoryInterface
{
    public function __construct(Chef $model)
    {
        parent::__construct($model);
    }
}
