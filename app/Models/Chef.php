<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class Chef extends Model
{
    use Constants;
    protected $guarded=[];

    public function getStatus(){
      return [
        '0' => 'Awaiting Approval',
        '1' => 'Chef Approved',
        '2' => 'Chef Declined',
        '3' => 'Chef Suspended',
      ][$this->status];
    }

    function getType(){
      return $this->type == 0 ? "Chef" : "Restaurant";
    }

    public function getFullName(){
        return $this->fname.' '.$this->lname;
    }

    public function user(){
      return  $this->belongsTo(User::class);
    }

    public function getDisplayName(){
      return ucwords($this->user->getFullName());
  }

    public function getImage()
    {
        if(empty(optional($this->user)->image)){
            return my_asset('default_images/user.png');
        }
      return getFileFromStorage($this->userAvatartImagePath.'/'.$this->user->image ,'storage');
    }

    public function getDisplayImage()
    {
        if(empty(optional($this->user)->image)){
            return my_asset('default_images/user.png');
        }
      return getFileFromStorage($this->userAvatartImagePath.'/'.$this->user->image ,'storage');
    }


    public function getResturantRoute(){
      return $this->user->getResturantRoute();
    }


    public function foods(){
      return  $this->hasMany(Foods::class);
    }

    public function activeFoods(){
      return  $this->hasMany(Foods::class)->where("status" , $this->activeStatus);
    }

    public function country(){
      return  $this->belongsTo(Country::class);
    }

    public function state(){
      return  $this->belongsTo(State::class);
    }

    public function city(){
      return  $this->belongsTo(City::class);
    }

    public function getCuisines(){
      $food_cat_ids = $this->activeFoods->pluck("food_cat_id");
      $names = FoodCategory::whereIn("id", $food_cat_ids)->pluck("name");
      return array_to_string($names);
    }

    public function getAvailableTimes(){
      $times = $this->chef_times;
      $from = 0;
      $to = 0;
      $days = collect();
      foreach($times as $time){
        if($from >= $time->from){
          $from = $time->from ;
        }
        if($to <= $time->to){
          $to = $time->to ;
        }
        $days->push(str_limit($time->day , 3 , ''));
      }
      return ucwords(getTimeForChef("Am" , $from , "")." to ".getTimeForChef("Pm" , $to , "")." (".array_to_string($days).")") ;
    }

    public function chef_times(){
      return  $this->hasMany(ChefTime::class);
    }

    public function getFullAddress(){
      return  $this->kitchen_address.", ".optional($this->state)->name.",".optional($this->country)->name ;
    }

    public function getOnlineStatus(){
      return  "Online";
    }
}
