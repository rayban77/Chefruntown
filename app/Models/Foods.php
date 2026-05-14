<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class Foods extends Model
{
    use Constants;
    protected $table= 'foods';
    protected $guarded=[];

    public function getStatus(){
        return $this->getModelStatus($this->status);
    }

    public function getSlugAttribute(){
        return slugify($this->name);
    }

    public function getDishDetailsRoute(){
        return route('dish.details', ['id'=> $this->id , 'slug' => $this->slug ]);
    }


    public function chef()
	{
		return $this->belongsTo(Chef::class , 'chef_id');
    }


    public function category()
	{
		return $this->belongsTo(FoodCategory::class , 'food_cat_id');
    }

    public function region()
	{
		return $this->belongsTo(Region::class , 'region_id');
    }

    public function images()
	{
		return $this->hasMany(FoodImage::class , 'food_id')->orderby('id' , 'desc');
    }

    // public function getImage()
	// {
	// 	return getFileFromStorage($this->foodCoverImagesPath.'/'.$this->image ,'storage');
    // }

    public function defaultImage(){
        $default_img = null;
        $img = $this->images;
        if(!empty($default = $img->where('selected' , 1)->first())){
            $default_img = $default->getImage();
        }
        else{
            $default_img = optional($img->first())->getImage();
        }
        return empty($default_img) ? my_asset('default_images/dish.jpg') : $default_img;
    }

    public function getPrice(){
        return $this->price - $this->discount;
    }


    public function getFormattedPrice($places = 0 , $minusDiscount = true){
        if($minusDiscount){
            $price = $this->price - $this->discount;
        }
        else{
            $price = $this->price;
        }

        return format_money($price , $places);

    }

    public function reviews()
	{
		return $this->hasMany(FoodReview::class, "food_id")->orderby('id' , 'desc');
    }


    public function likes()
	{
		return $this->hasMany(FoodLike::class , "food_id")->orderby('id' , 'desc');
    }

    public function comments()
	{
		return $this->hasMany(FoodComment::class, "food_id")->orderby('id' , 'desc');
    }
}
