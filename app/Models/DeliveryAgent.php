<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class DeliveryAgent extends Model
{
    public function user(){
        return  $this->belongsTo(User::class , 'user_id');
    }

    use Constants;
    protected $guarded=[];

    public function getStatus(){
      return [
        '0' => 'Awaiting Approval',
        '1' => 'Delivery Agent Approved',
        '2' => 'Delivery Agent Declined',
        '3' => 'Delivery Agent Suspended',
      ][$this->status];
    }

    function getType(){
        return $this->type == 0 ? "DELIVERY" : "";
      }

    public function selfieImage()
	{
        return getFileFromStorage($this->deliveryAgentApplicationSelfieImagePath.'/'.$this->image ,'storage');

    }

    public function idImage()
	{
		return getFileFromStorage($this->deliveryAgentApplicationIdFilePath.'/'.$this->image ,'storage');
    }


    public function country(){
        return $this->belongsTo(Country::class);
    }

    public function state(){
        return $this->belongsTo(State::class);
    }

    public function city(){
        return $this->belongsTo(City::class);
    }
}
