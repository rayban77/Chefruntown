<?php

namespace App\Http\Controllers\User\Web;

use App\Http\Controllers\User\Main\WalletControl;
use Illuminate\Http\Request;

class WalletController extends WalletControl
{
    public function fund(Request $request)
    {
        $data = json_decode($this->_addToWallet($request)->content());
        if($data->success == false){
            alert()->error($data->msg, 'Try Again!');
            return redirect()->back();
        }
        // $data =  $data->data;
        alert()->success($data->msg, 'Success!');
        return redirect()->back();
    }

    public function withdraw(Request $request)
    {
        $data = json_decode($this->_withdrawFromWallet($request)->content());
        if($data->success == false){
            alert()->error($data->msg, 'Try Again!');
            return redirect()->back();
        }
        // $data =  $data->data;
        alert()->success($data->msg, 'Success!');
        return redirect()->back();
    }
}
