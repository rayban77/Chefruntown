<?php

namespace App\Http\Controllers\Chef\Main;

use App\Helpers\AppConstants;
use App\Models\Foods;
use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use App\Transformers\DishTransformer;
use App\Transformers\RegionTransformer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Constraint\IsJson;

class ChefFoodControl extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _index()
    {
        $user = $this->User->user();
        $dishes = Foods::where('chef_id',$user->chef->id)->get();
        $dishTrans = new DishTransformer();

        $data = [
            'dishes' => $dishTrans->collect($dishes),
        ];

        return validResponse('' , $data ,);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function _create()
    {
        // Food Region drop down start
        $regions = getAllRegions(null , true);
        $regionTrans = new RegionTransformer();

        $data = [
            'regions' => $regionTrans->collect($regions),
            'delivery_times' => getDeliveryTimes(),
         ];

         return validResponse('' , $data ,);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function _store(Request $request , $json = true)
    {
        DB::beginTransaction();
        try{
            $data = $this->validateJsonRequest($request);
            $data['chef_id'] = auth()->user()->chef->id;
            $data['status'] = $this->activeStatus;
            $food = Foods::create($data);
            $dataTrans = new DishTransformer();
            DB::commit();
            return validResponse('Dish created successfully' , $dataTrans->transform($food) , $request);
        }
        catch(ValidationException $e){
            DB::rollback();
            $message = "" . (implode(' ', Arr::flatten($e->errors())));
            return problemResponse($message , AppConstants::BAD_REQ_ERR_CODE , $request);
        }
        catch(Exception $e){
            $message = "Something went wrong while processing your request";
            session()->flash('error_msg' , $message);
            DB::rollback();
            return problemResponse($message , AppConstants::SERVER_ERR_CODE , $request , $e);
        }

    }


    protected function validateJsonRequest(Request $request){
        $validator = Validator::make($request->all() , [
            'name' => 'required|string',
            'food_cat_id' => 'required|string|exists:food_categories,id',
            'region_id' => 'required|string|exists:regions,id',
            'delivery_time' => 'required|string',
            'price' => 'required|string',
            'description' => 'required|string',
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

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function _edit($id)
    {
        $regions = getAllRegions();
        $regionTrans = new RegionTransformer();
        $dishTrans = new DishTransformer();
        $dish = Foods::where("id" , $id)->where("chef_id" , auth()->user()->chef->id)->firstOrFail();
        if(empty($dish)){
            request()->expectsJson() ?  problemResponse("Resource not found!" , AppConstants::BAD_REQ_ERR_CODE ) : abort('404');
        }
        $data = [
            'regions' => $regionTrans->collect($regions),
            'delivery_times' => getDeliveryTimes(),
            'dish' => $dishTrans->transform($dish),
         ];

        return validResponse('' , $data);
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
        DB::beginTransaction();
        try{
            $food = Foods::where("id" , $id)->where("chef_id" , auth()->user()->chef->id)->first();
            if(empty($food)){
                request()->expectsJson() ?  problemResponse("Resource not found!" , AppConstants::BAD_REQ_ERR_CODE ) : abort('404');
            }
            $data = $this->validateJsonRequest($request);
            $food->update($data);
            $dataTrans = new DishTransformer();
            DB::commit();
            return validResponse('Dish updated successfully' , $dataTrans->transform($food) , $request);
        }
        catch(ValidationException $e){
            DB::rollback();
            $message = "" . (implode(' ', Arr::flatten($e->errors())));
            return problemResponse($message , AppConstants::BAD_REQ_ERR_CODE , $request);
        }
        catch(Exception $e){
            session()->flash('error_msg' , $e->getMessage());
            DB::rollback();
            return problemResponse($e->getMessage() , AppConstants::SERVER_ERR_CODE , $request);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function _destroy($id)
    {
        DB::beginTransaction();
        try{
            Foods::where("id" , $id)->where("chef_id" , auth()->user()->chef->id)->delete();
            DB::commit();
            return validResponse('Dish deleted successfully');
        }
        catch(ValidationException $e){
            DB::rollback();
            $message = "" . (implode(' ', Arr::flatten($e->errors())));
            return problemResponse($message , AppConstants::BAD_REQ_ERR_CODE);
        }
        catch(Exception $e){
            session()->flash('error_msg' , $e->getMessage());
            DB::rollback();
            return problemResponse($e->getMessage() , AppConstants::SERVER_ERR_CODE);
        }
    }
}
