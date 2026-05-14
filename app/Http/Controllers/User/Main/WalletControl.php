<?php

namespace App\Http\Controllers\User\Main;

use App\Helpers\AppConstants;
use App\Http\Controllers\Controller;
use App\Models\DeliveryAddress;
use App\Models\Payment;
use App\Traits\PaymentGateWays;
use App\Transformers\DeliveryAddressTransformer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class WalletControl extends Controller
{
   use PaymentGateWays;

    public function _addToWallet(Request $request)
    {
        DB::beginTransaction();
        try{
            // dd($request->all());
            $validator = Validator::make($request->all() ,[
                'amount' => 'required|string',
                // "card_number" => "required|string",
                // "card_cvv" => "required|string",
                // "card_year" => "required|string",
                // "card_month" => "required|string",
                "payment_method" => "required|string",
            ]);



            if($validator->fails()){
                alert()->error($validator->errors(), 'errors!');
                // session()->flash('errors' , $validator->errors());
                throw new ValidationException($validator);
            }

            if($request["payment_method"] == AppConstants::STRIPE_PAYMENT){
                $processPayment = $this->processStripe($request);
            }

            if(empty($processPayment ?? null)){
                return problemResponse("Couldn`t determine payment method" , AppConstants::BAD_REQ_ERR_CODE , $request);
            }

            if (!$processPayment['success']) {
                return problemResponse($processPayment['msg'] , AppConstants::BAD_REQ_ERR_CODE , $request);
            }

            // dd($processPayment);
            $user = auth()->user();
            $process = addToUserWallet($user , $request->amount , $processPayment['payment']->id );
            if(!$process['success']){
                alert()->success($process['msg'] , AppConstants::BAD_REQ_ERR_CODE , $request);
                return problemResponse($process['msg'] , AppConstants::BAD_REQ_ERR_CODE , $request);
            }

            DB::commit();
            alert()->success('Funded successfully','Success');
            return validResponse('Funded successfully');

        }
        catch(ValidationException $e){
            DB::rollback();
            $message = "" . (implode(' ', Arr::flatten($e->errors())));
            alert()->error($message , AppConstants::BAD_REQ_ERR_CODE , $request);
            return problemResponse($message , AppConstants::BAD_REQ_ERR_CODE , $request);
        }
        catch(Exception $e){
            session()->flash('error_msg' , $e->getMessage());
            DB::rollback();
            alert()->error($e->getMessage() , AppConstants::SERVER_ERR_CODE , $request , $e);
            return problemResponse($e->getMessage() , AppConstants::SERVER_ERR_CODE , $request , $e);
        }

    }


    public function _withdrawFromWallet(Request $request)
    {
        DB::beginTransaction();
        try{

            $validator = Validator::make($request->all() ,[
                'amount' => 'required|string',
            ]);

            if($validator->fails()){
                session()->flash('errors' , $validator->errors());
                throw new ValidationException($validator);
            }

            $user = auth()->user();
            $process = withdrawFromUserWallet($user , $request->amount);
            if(!$process['success']){
                return problemResponse($process['msg'] , AppConstants::BAD_REQ_ERR_CODE , $request);
            }

            DB::commit();
            return validResponse('Withdrawal successfully');
        }
        catch(ValidationException $e){
            DB::rollback();
            $message = "" . (implode(' ', Arr::flatten($e->errors())));
            return problemResponse($message , AppConstants::BAD_REQ_ERR_CODE , $request);
        }
        catch(Exception $e){
            session()->flash('error_msg' , $e->getMessage());
            dd($e->getMessage());
            DB::rollback();
            return problemResponse($e->getMessage() , AppConstants::SERVER_ERR_CODE , $request);
        }

    }

}
