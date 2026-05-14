<?php

namespace App\Http\Controllers\Chef\Api;

use App\Http\Controllers\Controller;
use App\Models\Chef;
use Exception;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    // public function applyChef(){
    //     $user = auth('web')->user();
    //     return view('chef.applyChef');
    // }


    // public function submitChef(Request $request){
    //     $user =  auth('web')->user();
    //     $request['user_id'] = $user->id;

    //     $find = Chef::whereUserId($user->id)->where('status', 0);
    //     $count = $find->count();

    //     if($count > 0){
    //         return response()->json([
    //             'success' => true,
    //             'msg' => 'Application already exists!',
    //         ]);
    //     }

    //     $data = $request->validate([
    //         'user_id' => 'required',
    //         'selfie' => 'required|image',
    //         'social_no' => 'required',
    //         'id_card' => 'required|image',
    //         'dob' => 'required',
    //         'phone_2' => 'required',
    //         'kitchen_address' => 'required',
    //     ]);

    //     try{

    //         $Selfie_image = $request->file('selfie');
    //         $data['selfie'] = putFileInPrivateStorage($Selfie_image , $this->chefApplicationSelfieImagePath);
    //         if(!empty($id_card_image = $request->file('id_card'))){
    //             $data['id_card'] = putFileInPrivateStorage($id_card_image , $this->chefApplicationIdFilePath);
    //         }

    //         $data['status'] = 0;

    //         if(!empty($find->first())){
    //             $data['apply_count'] = $find->first()->apply_count + 1;
    //         }
    //         else{
    //             $data['apply_count'] = 1;
    //         }

    //        Chef::create($data);
    //         return response()->json([
    //             'success' => true,
    //             'msg' => 'Application submitted successfully!',
    //         ]);
    //     }
    //     catch(Exception $e){
    //         return response()->json([
    //             'success' => false,
    //             'msg' => 'An error ocurred while processing your request!',
    //         ]);
    //     }
    // }

}
