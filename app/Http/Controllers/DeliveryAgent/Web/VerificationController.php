<?php

namespace App\Http\Controllers\DeliveryAgent\Web;

use App\Http\Controllers\DeliveryAgent\Main\HomeControl;
use App\Http\Controllers\Controller;
use App\Models\DeliveryAgent;
use App\Models\Country;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends HomeControl
{
    public function applyAgent(){
        $user = auth('web')->user();
        $countries = Country::orderby("name")->get();
        return view('delivery_agent.applyAgent', [ 'countries' => $countries , 'user' => $user]);
    }


    public function submitAgent(Request $request){
       return $this->agentApplication($request);
    }
}
