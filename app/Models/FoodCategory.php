<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class FoodCategory extends Model
{
    use Constants;
    protected $guarded=[];

    public function getStatus(){
        return $this->getModelStatus($this->status);
    }


    public function region(){
        return  $this->belongsTo(Region::class);
    }

    public function getImage()
	{
        // return getFileFromStorage($this->foodCoverImagesPath.'/'.$this->image ,'storage');
		return getFileFromStorage($this->foodCategoryCoverImagesPath.'/'.$this->image , 'storage');
    }
}
