<?php

namespace App\Http\Controllers\Chef\Web;

use App\Http\Controllers\Chef\Main\OrderControl;
use Illuminate\Http\Request;

class OrderController extends OrderControl
{

    public function index()
    {
        $data = json_decode($this->_index()->content());
        $orderItems = $data->data->data;
        $pagination = $data->data->paginated_meta;

        return view('chef.orders.index', compact('orderItems', 'pagination'));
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
        $data = json_decode($this->_update($request)->content());
        if ($data->success) {
            alert()->success($data->msg);
        } else {
            alert()->error($data->msg);
        }
        return back();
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

    public function foodReady(Request $request)
    {
        $data = json_decode($this->markFoodAsReady($request)->content());
        alert()->success($data->msg);
        return back();
    }
}
