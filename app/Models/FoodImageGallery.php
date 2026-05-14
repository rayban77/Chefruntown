<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class FoodImageGallery extends Model
{
    use Constants;
    protected $guarded=[];

    public function getStatus(){
        return $this->getModelStatus($this->status);
    }

    public function category(){
        return $this->belongsTo(FoodImageCategory::class , "food_image_category_id" , "id");
    }

    public function getImage()
	{
        if(strtolower($this->source) == 'upload'){
		    return getFileFromStorage($this->foodCoverImagesPath.'/'.$this->image ,'storage');
        }
        else{
            return $this->image;
        }
    }
}
