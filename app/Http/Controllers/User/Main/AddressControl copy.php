<?php

namespace App\Http\Controllers\User\Main;

use App\Helpers\AppConstants;
use App\Http\Controllers\Controller;
use App\Models\DeliveryAddress;
use App\Transformers\DeliveryAddressTransformer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AddressControlCopy extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function _store(Request $request)
    {
        DB::beginTransaction();
        try{
            $data = $this->validateJsonRequest($request);
            $data['user_id'] = auth()->id();
            $data = DeliveryAddress::create($data);
            $dataTrans = new DeliveryAddressTransformer();
            DB::commit();
            return validResponse('Address created successfully' , $dataTrans->transform($data) , $request);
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


    public function validateJsonRequest(Request $request)
    {
        $validator = Validator::make($request->all() ,[
            'name' => 'required',
            'apartment_no' => 'required',
            'address' => 'required',
            'zip_code' => 'required',
            'town' => 'required',
            'city' => 'required',
            'state' => 'required',
            'country' => 'required',
            'phone' => 'required',
            'phone_2' => 'required',
        ]);

        if($validator->fails()){
            session()->flash('errors' , $validator->errors());
            throw new ValidationException($validator);
        }
        return $validator->validated();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function _show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function _edit($id)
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
    public function _update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function _destroy($id)
    {
        //
    }
}
