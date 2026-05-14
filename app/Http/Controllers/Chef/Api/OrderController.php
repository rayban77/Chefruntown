<?php

namespace App\Http\Controllers\Chef\Api;

use App\Http\Controllers\Chef\Main\OrderControl;
use Illuminate\Http\Request;

class OrderController extends OrderControl
{

    public function index()
    {
        return $this->_index();
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        return $this->_update($request);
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
