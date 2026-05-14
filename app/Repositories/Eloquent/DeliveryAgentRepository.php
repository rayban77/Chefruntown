<?php

namespace App\Repositories\Eloquent;

use App\Models\DeliveryAgent;
use App\Repositories\Eloquent\BaseRepository;
use App\Repositories\Interfaces\DeliveryAgentRepositoryInterface;

class DeliveryAgentRepository extends BaseRepository implements DeliveryAgentRepositoryInterface
{
    public function __construct(DeliveryAgent $model)
    {
        parent::__construct($model);
    }
}
