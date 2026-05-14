<?php

namespace App\Http\Controllers\Chef\Web;

use App\Http\Controllers\Chef\Main\ChefFoodImageControl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChefFoodImageController extends ChefFoodImageControl
{

    public function index()
    {
        //
    }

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
        $data = json_decode($this->_storeChef($request)->content());
        if($data->success == false){
            return redirect()->back();
        }
        return redirect()->back()->with('success_msg' , $data->msg);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = json_decode($this->_showChef($id)->content());
        if($data->success == false){
            return redirect()->back();
        }
        $dish =  $data->data;
        return view('chef.dish.images' , compact('dish'))->with('success_msg' , $data->msg);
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
        $data = json_decode($this->_updateChef($request , $id)->content());
        if($data->success == false){
            return redirect()->back();
        }
        return redirect()->back()->with('success_msg' , $data->msg);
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
        return redirect()->back()->with('success_msg' , $data->msg);
    }
}
