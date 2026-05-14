<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Foods;
use App\Models\FoodImage;
use App\Models\FoodCategory;
use App\Transformers\FoodCategoryTransformer;
use App\Transformers\RegionTransformer;
use Auth;
use Stevebauman\Location\Facades\Location;

class WebController extends Controller
{

    public function index(Request $request){
        $dishes = Foods::where('status', $this->activeStatus)->get();
        $food_cat = FoodCategory::get();
        $regions = getAllRegions();
        $my_location = getLocation();
        return view('web.index',compact('dishes','food_cat' , 'regions' , 'my_location'));
    }

    public function dish_info($id){
        $dish = Foods::where('id', $id)->where('status', 'Active')->first();
        return view('web.dish_details', compact('dish'));
    }

    public function how_to_order(){
        return view('web.how_to_order');
    }

    public function contact_us(){
        return view('web.contact_us');
    }

    public function about_us(){
        return view('web.about_us');
    }

    public function our_blog(){
        return view('web.our_blog');
    }

    public function blog_details(){
        return view('web.blog_detail');
    }

    public function partner_with_us(){
        return view('web.partner_with_us');
    }

    public function read_file($path)
    {
        return getFileFromPrivateStorage(decrypt($path));
    }

    public function regionFoodCategories($id){
        $data = getRegionFoodCategories($id);
        $dataTrans = new FoodCategoryTransformer();
        return response()->json($dataTrans->collect($data));
    }
}
