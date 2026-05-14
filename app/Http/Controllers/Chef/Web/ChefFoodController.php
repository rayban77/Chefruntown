<?php

namespace App\Http\Controllers\Chef\Web;

use App\Http\Controllers\Chef\Main\ChefFoodControl;
use App\Models\Foods;
use App\Models\FoodCategory;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChefFoodController extends ChefFoodControl
{

    public function index()
    {
        $data = json_decode($this->_index()->content());
        $dishes =  $data->data->dishes;
        return view('chef.dish.index' , compact('dishes'));
    }

    public function create()
    {
        $data = json_decode($this->_create()->content());
        $regions = $data->data->regions;
        $delivery_times = $data->data->delivery_times;
        return view('chef.dish.create' , compact('regions' , 'delivery_times' ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $data = json_decode($this->_store($request)->content());
        if($data->success == false){
            return redirect()->back();
        }
        $dish =  $data->data;
        return redirect()->route('chef.image.show' , $dish->id)->with('success_msg' , $data->msg);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // $approval = Food::where('chef_id',Auth::User()->id)->get();
        // return view('chef.home')->with(compact('approval'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data =json_decode($this->_edit($id)->content());
        $regions = $data->data->regions;
        $delivery_times = $data->data->delivery_times;
        $dish =  $data->data->dish;
        return view('chef.dish.edit' , compact('regions' , 'delivery_times' , 'dish'));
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
        $data = json_decode($this->_update($request , $id)->content());
        if($data->success == false){
            return redirect()->back();
        }
        $dish =  $data->data;
        return redirect()->back()->with('success_msg' , $data->msg )->with('dish', $dish);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = json_decode($this->_destroy($id)->content());
        if($data->success == false){
            return redirect()->back();
        }
        $dish =  $data->data;
        return redirect()->back()->with('success_msg' , $data->msg );
    }
}
