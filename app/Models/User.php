<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable , Constants;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'fname','lname', 'email', 'password', 'gender', 'role', 'phone', 'provider', 'provider_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relationships

    public function chef(){
        return $this->hasOne(Chef::class);
    }

    public function addresses(){
        return $this->hasMany(DeliveryAddress::class);
    }

    public function agent(){
        return $this->hasOne(DeliveryAgent::class , "user_id");
    }

    public function getResturantRoute(){
        return route('web.chef.info' , ['id' => $this->id , 'slug' => slugify($this->getFullName())]);
    }

    public function getFullName(){
        return $this->fname.' '.$this->lname;
    }

    public function getStatus(){
        return $this->getModelStatus($this->status);
    }

    public function getImage()
	{
        if(empty($this->image)){
            return my_asset('default_images/user.png');
        }
		return getFileFromStorage($this->userAvatartImagePath.'/'.$this->image ,'storage');
    }
}
