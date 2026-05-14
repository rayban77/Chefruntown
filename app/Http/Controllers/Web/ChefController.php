<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Chef;
use App\Models\Country;
use App\Models\FoodCategory;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class ChefController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $chefs = Chef::inRandomOrder()->paginate(20);
        $popular_chefs = Chef::inRandomOrder()->paginate(30);
        return view('web.chefs' , compact('chefs', 'popular_chefs'));
    }

    public function info($id)
    {
        $user = $this->User->find($id);
        $chef = $user->chef;
        $popular_chefs = Chef::inRandomOrder()->paginate(30);
        return view('web.chef_detail' , compact('user', 'chef' , 'popular_chefs'));
    }
}
