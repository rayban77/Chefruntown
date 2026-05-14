<?php

namespace App\Http\Controllers\Chef\Main;

use App\Helpers\AppConstants;
use App\Models\FoodImage;
use App\Http\Controllers\Controller;
use App\Models\FoodImageGallery;
use App\Models\Foods;
use App\Transformers\DishImageGalleryTransformer;
use App\Transformers\DishImageTransformer;
use App\Transformers\DishTransformer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ChefFoodImageControl extends Controller
{   
    public $imagePath = 'food/images';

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
            $data = $this->validateRequest($request);

            $image = $request->file('image');
            $data['image'] = putFileInPrivateStorage($image , $this->foodCoverImagesPath);

            $foodimage = FoodImage::create($data);
            $dataTrans = new DishImageTransformer();
            DB::commit();
            return validResponse('Dish image created successfully' , $dataTrans->transform($foodimage) , $request);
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

    protected function validateRequest(Request $request){
        $validator = Validator::make($request->all() , [
            'food_id' => 'required|string|exists:foods,id',
            'image' => 'required|mimetypes:'.imageMimes(),
            'selected' => 'required|string',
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
        $dish = Foods::where("id" , $id)->where("chef_id" , auth()->user()->chef->id)->first();
        if(empty($foodimage)){
            request()->expectsJson() ?  problemResponse("Resource not found!" , AppConstants::BAD_REQ_ERR_CODE ) : abort('404');
        }
        $dataTrans = new DishTransformer();
        return validResponse('Dish images loaded successfully' , $dataTrans->transform($dish , true , true));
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
        DB::beginTransaction();
        try{
            $data = $this->validateRequest($request);
            $foodimage = FoodImage::where('id' , $id)->whereHas('food' , function($query){
                $query->where("chef_id" , auth()->user()->chef->id);
            })->first();

            if(empty($foodimage)){
                request()->expectsJson() ?  problemResponse("Resource not found!" , AppConstants::BAD_REQ_ERR_CODE ) : abort('404');
            }

            if($image = $request->file('image')){
                $data['image'] = putFileInPrivateStorage($image , $this->foodCoverImagesPath);
                deleteFileFromPrivateStorage($foodimage->getImage());
            }

            $foodimage->update($data);
            $dataTrans = new DishImageTransformer();
            DB::commit();
            return validResponse('Dish image updated successfully' , $dataTrans->transform($foodimage) , $request);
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
            $foodimage = FoodImage::where('id' , $id)->whereHas('food' , function($query){
                $query->where("chef_id" , auth()->user()->chef->id);
            })->first();

            if(empty($foodimage)){
                request()->expectsJson() ?  problemResponse("Resource not found!" , AppConstants::BAD_REQ_ERR_CODE ) : abort('404');
            }

            deleteFileFromPrivateStorage($foodimage->getImage());
            $foodimage->delete();
            DB::commit();
            return validResponse('Dish image deleted successfully');
        }
        catch(ValidationException $e){
            DB::rollback();
            $message = "" . (implode(' ', Arr::flatten($e->errors())));
            return problemResponse($message , AppConstants::BAD_REQ_ERR_CODE );
        }
        catch(Exception $e){
            session()->flash('error_msg' , $e->getMessage());
            DB::rollback();
            return problemResponse($e->getMessage() , AppConstants::SERVER_ERR_CODE);
        }
    }


    public function _filter(Request $request)
    {
        try{
            $searchWord = $request["searchKeyword"];
            $images = FoodImageGallery::whereHas("category" , function($query) use ($searchWord){
                $query->where("name" , "like" , "%".$searchWord."%");
            })->paginate(60);

            $dataTrans = new DishImageGalleryTransformer();
            return validResponse('Dish image loaded successfully' , $dataTrans->collect_pagination($images) , $request);
        }
        catch(ValidationException $e){
            $message = "" . (implode(' ', Arr::flatten($e->errors())));
            return problemResponse($message , AppConstants::BAD_REQ_ERR_CODE , $request);
        }
        catch(Exception $e){
            session()->flash('error_msg' , $e->getMessage());
            return problemResponse($e->getMessage() , AppConstants::SERVER_ERR_CODE , $request);
        }
    }

    public function _storeChef(Request $request)
    {
        DB::beginTransaction();
        try{
            $validator = Validator::make($request->all() , [
                'food_id' => 'required|string|exists:foods,id',
                'images' => 'required|string',
            ]);
            if($validator->fails()){
                session()->flash('errors' , $validator->errors());
                throw new ValidationException($validator);
            }
            $data = $validator->validated();
            $splitImageIds = explode(',', $data['images']);
            $foodImages = collect();
            foreach($splitImageIds as $id){
                $foodGal = FoodImageGallery::find($id);
                if(!empty($foodGal)){
                    $foodImages->push(
                        FoodImage::firstOrCreate([
                        "food_id" => $data['food_id'],
                        "food_image_gallery_id" => $foodGal->id,
                        ])
                    );
                }

            }

            $dataTrans = new DishImageTransformer();
            DB::commit();
            return validResponse('Dish images created successfully' , $dataTrans->collect($foodImages) , $request);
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

    public function _showChef($id)
    {
        $dish = Foods::find($id);
        $dataTrans = new DishTransformer();
        return validResponse('Dish images loaded successfully' , $dataTrans->transform($dish , true , true));
    }


    public function _updateChef(Request $request , $id)
    {
        DB::beginTransaction();
        try{
            $validator = Validator::make($request->all() , [
                'selected' => 'required|string',
            ]);
            if($validator->fails()){
                session()->flash('errors' , $validator->errors());
                throw new ValidationException($validator);
            }
            $data = $validator->validated();
            $foodImage = FoodImage::find($id);
            if(empty($foodImage)){
                return problemResponse("Image not found" , AppConstants::NOT_FOUND_CODE , $request);
            }
            if($data['selected'] == "1"){
                FoodImage::where("food_id" , $foodImage->food_id)->update(["selected" => 0]);
            }
            $foodImage->update($data);
            $dataTrans = new DishImageTransformer();
            DB::commit();
            return validResponse('Dish image updated successfully' , $dataTrans->transform($foodImage) , $request);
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


}
