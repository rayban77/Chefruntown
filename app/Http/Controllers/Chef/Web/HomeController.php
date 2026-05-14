<?php

namespace App\Http\Controllers\Chef\Web;

use App\Http\Controllers\Chef\Main\HomeControl;
use App\Models\Food;
use App\Models\FoodCategory;
use App\Models\Foods;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends HomeControl
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $summary = [
            "earnings" => [
                "amount" => 0,
                "pending" => 0,
                "completed" => 0,
                "month_percent" => "0%",
            ],
            "withdrawals" => [
                "amount" => 0,
                "pending" => 0,
                "completed" => 0,
                "month_percent" => "0%",
            ],
            "orders" => [
                "total" => 0,
                "pending" => 0,
            ],
            "clients" => [
                "total" => 0,
                "pending" => 0,
            ],
        ];

        $transactions = collect();
        return view('chef.home' , compact('summary' , 'transactions'));
    }

    public function food_cats(Request $request){
        $data = $this->chef_food_cats($request);
        return response()->json($request['region_id']);
    }

    public function account(){
        $transactions = collect();
        return view('chef.account' ,  compact('transactions'));
    }
}
