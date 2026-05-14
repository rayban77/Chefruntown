<?php

namespace App\Http\Controllers\User\Main;

use App\Helpers\AppConstants;
use App\Http\Controllers\Controller;
use App\Models\DeliveryAddress;
use App\Models\FoodComment;
use App\Models\FoodReview;
use App\Transformers\DeliveryAddressTransformer;
use App\Transformers\FoodCommentTransformer;
use App\Transformers\FoodReviewTransformer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class DishControl extends Controller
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
    public function _storeComment(Request $request)
    {
        DB::beginTransaction();
        try{
            $data = $this->validateCommentRequest($request);
            $data["user_id"] = auth()->id();
            $data = FoodComment::create($data);
            $dataTrans = new FoodCommentTransformer();
            DB::commit();
            // alert()->success('Comment created successfully!', 'Success');
            // return redirect()->back();
            return validResponse('Comment created successfully' , $dataTrans->transform($data) , $request);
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


    public function validateCommentRequest(Request $request)
    {
        $validator = Validator::make($request->all() ,[
            'food_id' => 'required|exists:foods,id',
            'comment' => 'required|string',
            'parent_id' => 'nullable|string',
        ]);

        if($validator->fails()){
            session()->flash('errors' , $validator->errors());
            throw new ValidationException($validator);
        }
        return $validator->validated();
    }



    public function _storeReview(Request $request)
    {
        DB::beginTransaction();
        try{
            $data = $this->validateReviewRequest($request);
            $data["user_id"] = auth()->id();
            $review = FoodReview::where('user_id' , $data['user_id'])->where('food_id' , $data['food_id'])->first();
            if(!empty($review)){
                $review->update($data);
            }
            else{
                $review = FoodReview::create($data);
            }
            $data = $review;
            $dataTrans = new FoodReviewTransformer();
            DB::commit();
            return validResponse('Review saved successfully' , $dataTrans->transform($data) , $request);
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


    public function validateReviewRequest(Request $request)
    {
        $validator = Validator::make($request->all() ,[
            'food_id' => 'required|exists:foods,id',
            'rating' => 'required|string',
            'comment' => 'required|string',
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
