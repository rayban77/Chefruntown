<?php

namespace App\Http\Controllers\Chef\Web;

use App\Http\Controllers\Chef\Main\HomeControl;
use App\Http\Controllers\Controller;
use App\Models\Chef;
use App\Models\ChefTime;
use App\Models\Country;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends HomeControl
{
    public function applyChef(){
        $user = auth('web')->user();
        $countries = Country::orderby("name")->get();
        return view('chef.applyChef', [ 'countries' => $countries , 'user' => $user]);
    }


    public function submitChef(Request $request){
       return $this->chefApplication($request);
    }

}
