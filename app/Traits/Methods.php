<?php

namespace App\Traits;

use App\Helpers\AppConstants;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use App\Models\Setting;

trait Methods
{

    // use ModelIndex;

    public function new(){
        Redis::get();
    }

    public function logError($action , $error){
        $this->ErrorLog->create([
            'action' => $action,
            'error' => $error
        ]);
    }

    public function adminAccount(){
        $admin = User::where('role', 2)->where('sub_role' , 1)->where('status' , 1)->first();
        if(empty($admin)){
            $user = User::first();
            if(!empty($user)){
                return  $user->update(['role' => 2 , 'sub_role' => 1 , 'status' => 1]);
            }
            else{
                return null;
            }
        }
        return $admin;
    }

    public function ceoAccount(){
        $user = User::where('email', 'ugoloconfidence@gmail.com')->first();
        if(empty($user)){
            return $this->adminAccount();
        }
        return $user;
    }

    public function account_no(){
        $number = rand(1000000000,9999999999);
        $check = User::where('account_no',$number)->count();
        if($check == 0){
            return $number;
        }
        return $this->account_no();
    }


    public function deliveryAgentRule(User $user){
        // dump($user->role == AppConstants::DELIVERY_AGENT_USER_TYPE);
        // dump(!empty($agent = $user->agent));
        // dd(optional($agent)->status == AppConstants::STATUS_ACTIVE);
        // return true;
        return (
            $user->role == AppConstants::DELIVERY_AGENT_USER_TYPE && 
            !empty($agent = $user->agent) && 
            $agent->status == AppConstants::STATUS_ACTIVE
        ); 
    }


    public function generateOrderRef()
    {
        $lastOrder = Order::orderby("id", "desc")->first();
        if (!empty($ref = $lastOrder->reference_no)) {
            $reference = $ref + 1;
        } else {
            $reference = 1000;
        }
        $check = Order::where("reference_no", $reference)->count();
        if ($check > 0) {
            return $this->generateOrderRef();
        }
        return $reference;
    }

}
