<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class FoodImage extends Model
{
    use Constants;
    protected $guarded=[];

    public function getStatus(){
        return $this->getModelStatus($this->status);
    }

    public function foodGallery(){
        return $this->belongsTo(FoodImageGallery::class , "food_image_gallery_id" , "id");
    }

    public function getImage()
	{
		return $this->foodGallery->getImage();
    }
}
