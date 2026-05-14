<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class FoodComment extends Model
{
    use Constants;
    protected $guarded=[];

    public function getStatus(){
        return $this->getModelStatus($this->status);
    }

    public function food(){
        return $this->belongsTo(Foods::class , 'food_id' , 'id');
    }

    public function user(){
        return $this->belongsTo(User::class , 'user_id' , 'id');
    }

    public function parent(){
        return $this->belongsTo(FoodComment::class , 'parent_id' , 'id');
    }
}

