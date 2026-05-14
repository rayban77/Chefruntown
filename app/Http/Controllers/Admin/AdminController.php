<?php

namespace App\Http\Controllers\Admin;

use App\Models\Foods;
use App\Models\FoodCategory;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Region;
use App\Helpers\AppConstants;
use Illuminate\Support\Facades\DB;
use Exception;
use Auth;
use App\Models\DeliveryAgent;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = auth('web')->user();
        return view('admin.home', compact('user'));
    }

    public function unapproved_dishes(){
        $user = auth('web')->user();
        $verifications = Foods::where('status','Pending')->get();
        return view('admin.dishes.unapproved.index',compact('verifications','user'));
    }

    public function verify_dish_info($id)
    {
        $verification = Foods::findorfail($id);

        return view('admin.dishes.unapproved.info',compact('verification'));
    }

    public function verify_dish_status(Request $request, $id)
    {
        $data = $request->validate([
            'status'=> 'required|string',
            'comment'=> 'nullable|string',
        ]);
        $verification = Foods::findorfail($id);
        $verification->update($data);
        return redirect()->route('unapproved_dishes')->with('status','Chef '.$data['status'].' successfully!');
    }

    public function approved_dishes(Request $request){
        $approval = Foods::where('status','Approved')->get();
        foreach ($approval as $key => $value) {
            $chef_fname = User::where(['id'=>$value->chef_id])->first();
            $chef_lname = User::where(['id'=>$value->chef_id])->first();
            $approval[$key]->chef_fname = $chef_fname->fname;
            $approval[$key]->chef_lname = $chef_lname->lname;
        }

        foreach ($approval as $key => $value) {
            $foodcategory_name = FoodCategory::where(['id'=>$value->food_cat_id])->first();
            $approval[$key]->foodcategory_name = $foodcategory_name->name;
        }

        foreach ($approval as $key => $value) {
            $region_name = Region::where(['id'=>$value->region_id])->first();
            $approval[$key]->region_name = $region_name->name;
        }
        return view('admin.dishes.approved.index',compact('approval'));
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
