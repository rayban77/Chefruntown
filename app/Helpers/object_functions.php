<?php

use App\Helpers\AppConstants;
use App\Models\FoodCategory;
use App\Models\OrderItem;
use App\Models\Region;
use App\Models\User;
use App\Transformers\OrderItemTransformer;

function getAllContinents($continent = null){
    $continents = [
        1 => 'Africa',
        2 => 'Antarctica',
        3 => 'Asia',
        4 => 'Australia',
        5 => 'Europe',
        6 => 'North America',
        7 => 'South America',
    ];
    if(!empty($continent)){
        return $continents[$continent];
    }
    return $continents;
}


function getDeliveryTimes($time = null){
    $times = [
        1 => '1 Min',
        2 => '5 Min',
        3 => '10 Min',
        4 => '15 Min',
        5 => '20 Min',
        6 => '30 Min',
        7 => '1 hour',
        8 => '1 hour , 30 Minutes',
    ];
    if(!empty($time)){
        return $times[$time];
    }
    return $times;
}


function getAllRegions($region = null , $force = false){
    $key = 'all_regions';
    if(session()->has($key) && !$force){
        $regions = session()->get($key);
    }
    else{
        $regions = Region::orderby("name" , "desc")->get();
        session()->put($key , $regions);
    }
    if(!empty($region)){
        foreach($regions as $reg){
            if($reg->id == $region){
                return $reg;
            }
        }
        return null;
    }
    return $regions;
}



function getAllFoodCategories($category = null){
    $key = 'all_food_categories';
    if(session()->has($key)){
        // dump('cached');
        $cats = session()->get($key);
    }
    else{
        // dump('raw');
        $cats = FoodCategory::get();
        session()->put($key , $cats);
    }
    if(!empty($category)){
        foreach($cats as $cat){
            if($cat->id == $category){
                return $cat;
            }
        }
        return null;
    }
    return $cats;
}


function getRegionFoodCategories($region_id , $order = 'asc'){
    $region = getAllRegions($region_id);
    if(empty($region)){
        return null;
    }
    $cats = getAllFoodCategories();
    $categories = collect();
    foreach($cats as $cat){
        if($cat->region_id == $region->id){
            $categories->push($cat);
        }
    }
    if($order == 'asc'){
        $desc = false;
    }
    else{
        $desc = true;
    }
    $categories->sortBy('title' , SORT_REGULAR , $desc);
    return $categories;
}

function getChefSidebarOrders(){
    if(userRole('CHEF')){
        $user = auth()->user();
        $chef = $user->chef;
        $orderBuilder = OrderItem::whereHas('dish' , function($query) use ($chef){
            $query->where('chef_id' , $chef->id);
        })->orderby("id" , "desc");
        $dataTrans = new OrderItemTransformer();
        $pending = $orderBuilder->where('status' , AppConstants::DISH_ORDER_RECEIVED)->limit(5)->get();
        $processing = $orderBuilder->where('status' , AppConstants::DISH_AWAITING_CONFIRMATION)->limit(5)->get();
        return [
            'pending_orders' => $dataTrans->collect($pending),
            'pending_count' => $pending->count(),
            'processing_orders' =>  $dataTrans->collect($processing),
            'processing_count' => $processing->count(),
            'all_count' => $pending->count() + $processing->count(),
        ];
    }
    return null;
}


function getTimeForChef($prefix , $index = null , $unit = ".00 "){
    $time = [
        0 => "12".$unit.$prefix,
        1 => "1".$unit.$prefix,
        2 => "2".$unit.$prefix,
        3 => "3".$unit.$prefix,
        4 => "4".$unit.$prefix,
        5 => "5".$unit.$prefix,
        6 => "6".$unit.$prefix,
        7 => "7".$unit.$prefix,
        8 => "8".$unit.$prefix,
        9 => "8".$unit.$prefix,
        10 => "10".$unit.$prefix,
        11 => "11".$unit.$prefix,
    ];

    return !is_null($index) ? $time[$index] : $time;
}



function getWeekDays($index = null){
    $days = [
        1 => "Sunday",
        2 => "Monday",
        3 => "Tueday",
        4 => "Wednesday",
        5 => "Thursday",
        6 => "Friday",
        7 => "Saturday",
    ];
    return !is_null($index) ? $days[$index] : $days;
}


/**
 * Get or update dish progess
 * @param $mode = GET or UPDATE
 * @param $action
 * @param $oldData
 */
function getDishProgress($mode = "GET", $oldData = null, $action = null, User $actor = null)
{
    $timestamp = now();
    $actingUser = !empty($actor) ? $actor : auth()->user();
    $id_ = $actingUser->id;
    $name_ = $actingUser->getFullName();
    $adminRole = AppConstants::ADMIN_USER_TYPE;
    $chefRole = AppConstants::CHEF_USER_TYPE;
    $userRole = AppConstants::DEFAULT_USER_TYPE;
    $deliveryRole = AppConstants::DELIVERY_AGENT_USER_TYPE;
    $stages = [
        AppConstants::DISH_PROGRESS_ORDER_RECEIVED => [
            "key" => AppConstants::DISH_PROGRESS_ORDER_RECEIVED,
            "id" => AppConstants::DISH_ORDER_RECEIVED,
            "active" => false,
            "label" => "Order Received!",
            "timestamp" => $timestamp,
            "actor" => [
                "id" => $id_,
                "name" => $name_,
            ],
            "visible_to" => [$adminRole, $chefRole , $userRole]
        ],
        AppConstants::DISH_PROGRESS_ORDER_CANCELLED => [
            "key" => AppConstants::DISH_PROGRESS_ORDER_CANCELLED,
            "id" => AppConstants::DISH_ORDER_CANCELLED,
            "active" => false,
            "label" => "Order Cancelled!",
            "timestamp" => $timestamp,
            "actor" => [
                "id" => $id_,
                "name" => $name_,
            ],
            "visible_to" => [$adminRole, $userRole]
        ],
        AppConstants::DISH_PROGRESS_AWAITING_CONFIRMATION => [
            "key" => AppConstants::DISH_PROGRESS_AWAITING_CONFIRMATION,
            "id" => AppConstants::DISH_AWAITING_CONFIRMATION,
            "active" => false,
            "label" => "Await Chef`s Confirmation!",
            "timestamp" => $timestamp,
            "actor" => [
                "id" => $id_,
                "name" => $name_,
            ],
            "visible_to" => [$adminRole, $chefRole]
        ],
        AppConstants::DISH_PROGRESS_ORDER_DECLINED => [
            "key" => AppConstants::DISH_PROGRESS_ORDER_DECLINED,
            "id" => AppConstants::DISH_ORDER_DECLINED,
            "active" => false,
            "label" => "Chef Declined!",
            "timestamp" => $timestamp,
            "actor" => [
                "id" => $id_,
                "name" => $name_,
            ],
            "visible_to" => [$adminRole, $chefRole , $userRole]
        ],
        AppConstants::DISH_PROGRESS_FOOD_READY => [
            "key" => AppConstants::DISH_PROGRESS_FOOD_READY,
            "id" => AppConstants::DISH_FOOD_READY,
            "active" => false,
            "label" => "Food Is Ready!",
            "timestamp" => $timestamp,
            "actor" => [
                "id" => $id_,
                "name" => $name_,
            ],
            "visible_to" => [$adminRole, $chefRole , $userRole , $deliveryRole]
        ],
        AppConstants::DISH_PROGRESS_PICKED_UP => [
            "key" => AppConstants::DISH_PROGRESS_PICKED_UP,
            "id" => AppConstants::DISH_PICKED_UP,
            "active" => false,
            "label" => "Food Is Picked Up!",
            "timestamp" => $timestamp,
            "actor" => [
                "id" => $id_,
                "name" => $name_,
            ],
            "visible_to" => [$adminRole, $userRole , $deliveryRole]
        ],
        AppConstants::DISH_PROGRESS_FOOD_DELIVERED => [
            "key" => AppConstants::DISH_PROGRESS_FOOD_DELIVERED,
            "id" => AppConstants::DISH_FOOD_DELIVERED,
            "active" => false,
            "label" => "Food Delivered!",
            "timestamp" => $timestamp,
            "actor" => [
                "id" => $id_,
                "name" => $name_,
            ],
            "visible_to" => [$adminRole, $userRole , $deliveryRole]
        ],
        AppConstants::DISH_PROGRESS_DELIVERY_CONFIRMED => [
            "key" => AppConstants::DISH_PROGRESS_DELIVERY_CONFIRMED,
            "id" => AppConstants::DISH_DELIVERY_CONFIRMED,
            "active" => false,
            "label" => "Food Delivery Confirmed!",
            "timestamp" => $timestamp,
            "actor" => [
                "id" => $id_,
                "name" => $name_,
            ],
            "visible_to" => [$adminRole , $deliveryRole]
        ],
        AppConstants::DISH_PROGRESS_PROCESS_COMPLETE => [
            "key" => AppConstants::DISH_PROGRESS_PROCESS_COMPLETE,
            "id" => AppConstants::DISH_PROCESS_COMPLETE,
            "active" => false,
            "label" => "Food Order Complete!",
            "timestamp" => $timestamp,
            "actor" => [
                "id" => $id_,
                "name" => $name_,
            ],
            "visible_to" => [$adminRole]
        ]
    ];
    $newStages = $stages;

    if (strtoupper($mode) == strtoupper("update")) {
        // If old data exists,  merge it first
        if (!empty($oldData)) {
            foreach ($oldData as $key => $value) {
                $newStages[$key] = $value;
            }
        }
        // Now update status based on incoming action
        $activeStatus = true;
        foreach ($stages as $key => $value) {
            $newStages[$key]["key"] = $key;
            $newStages[$key]["id"] = $value["id"] ?? null;
            $newStages[$key]["active"] = $activeStatus;
            $newStages[$key]["label"] = $value["label"];
            $newStages[$key]["visible_to"] = $value["visible_to"];
            if ($key == $action) {
                $newStages[$key]["actor"]["id"] = $actingUser->id;
                $newStages[$key]["actor"]["name"] = $actingUser->getFullName();
                $newStages[$key]["timestamp"] = $value["timestamp"];
                $activeStatus = false;
            }

            if ($newStages[$key]["active"] == false) {
                $newStages[$key]["actor"]["id"] = null;
                $stages[$key]["actor"]["name"] = null;
                $newStages[$key]["timestamp"] = $value["timestamp"];
            }
            else{

            }
        }
    }
    return $newStages;
}

function setDishHistory($title, User $actor, $action, $comment = null)
{
    return [
        "title" => $title,
        "actor" => [
            "id" => $actor->id,
            "name" => $actor->getFullName(),
        ],
        "action" => $action,
        "timestamp" => now(),
    ];
}
