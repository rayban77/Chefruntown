<?php

namespace App\Models;

use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class UserTransaction extends Model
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
}
