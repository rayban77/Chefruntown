<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use Constants;

    protected $guarded=[];

    public function getStatus(){
        return $this->getModelStatus($this->status);
    }

    public function user()
	{
		return $this->belongsTo(User::class);
    }

    public function payment(){
        return $this->belongsTo(Payment::class);
    }

    public function orderItems()
	{
		return $this->hasMany(OrderItem::class);
    }
}
