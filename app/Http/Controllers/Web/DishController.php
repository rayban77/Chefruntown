<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Foods;
use App\Models\FoodImage;
use App\Models\FoodCategory;
use App\Models\FoodComment;
use App\Models\FoodReview;
use App\Transformers\FoodCategoryTransformer;
use App\Transformers\RegionTransformer;
use Auth;

class DishController extends Controller
{

    public function index(Request $request){
        // dd($request->all());
        $searchKeyword = $request["searchKeyword"];
        $regions_f = $request["filter_regions"];
        $categories_f = $request["filter_categories"];
        $location_f = $request["filter_categories"];



        $builder = new Foods();
        if(!empty($searchKeyword)){
            $builder = $builder->where("name" , "like" , "%".$searchKeyword."%");

            // $words = explode(' ', $searchKeyword);
            // foreach($words as $word){
            //     $builder = $builder->where("name" , "like" , "%".$word."%");
            // }
        }

        if(!empty($regions_f) && !isset($regions_f['all']) ){
            $builder = $builder->whereIn("region_id" , $regions_f);
        }

        if(!empty($categories_f) && !isset($categories_f['all']) ){
            $builder = $builder->whereIn("food_cat_id" , $categories_f);
        }

        $dishes = $builder->paginate(30);
        $locations = getAllRegions();
        $categories = FoodCategory::orderby("name")->get();
        return view('web.dishes',[
            "dishes" => $dishes,
            "locations" => $locations,
            "locationIds" => $regions_f ?? [],
            "categoryIds" => $categories_f ?? [],
            "categories" => $categories,
            "searchKeyword" => $searchKeyword,
        ]);
    }

    public function info($id){
        $dish = Foods::findorfail($id);
        $dish->views_count = $dish->views_count+1;
        $dish->save();

        $cBuilder = FoodComment::where('food_id' , $id)->where('status' , $this->activeStatus);
        $rBuilder = FoodReview::where('food_id' , $id)->where('status' , $this->activeStatus);
        $meta = [
            "likes_count" => $dish->likes->where('status' , $this->activeStatus)->count(),
            "comments_count" => $cBuilder->count(),
            "reviews_count" => $rBuilder->count(),
            "views_count" => $dish->views_count,
        ];
        $comments = $cBuilder->paginate(20);
        $reviews = $rBuilder->paginate(20);
        $my_review = FoodReview::where('food_id' , $id)->where('user_id' , auth()->id())->first();

        return view('web.dish_details', compact('dish' , 'meta' , 'comments' , 'reviews' , 'my_review'));
    }

    public function dish_view(){
        $foods = Foods::get();
        $food_dropdown = "<option  disabled selected>Select</option>";
        foreach($foods as $food){
            $food_dropdown .= "<option value='".$food->id."'>".$food->name."</option>";
        }
        return view('dish',compact('foods','food_dropdown'));
    }

    public function place_order(Request $request){
        try{
            $data = $request->all();
            if (empty($data['food_id'])) {
                alert()->success('Dish is missing!');
                return redirect()->back();
            }

            $orders = new Order();
            $orders->food_id = $data['food_id'];
            $orders->delivery_time = $data['delivery_time'];
            $orders->user_id = auth()->user()->id;
            $orders->reference_no = random_int(1000000,999999999);
            //$orders->comment = $data['comment'];

            // dd($orders->reference_no);

            $orders->save();
            alert()->success('Dish Ordered successfully!');
            return redirect()->back();

        }
        catch(\Exception $e){

        }
    }

}
