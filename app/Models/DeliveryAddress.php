<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class DeliveryAddress extends Model
{
    use Constants;
    protected $guarded=[];

    public function getStatus(){
        return $this->getModelStatus($this->status);
    }


    public function user(){
        return  $this->belongsTo(User::class , 'user_id');
    }

}
