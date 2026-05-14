<?php

namespace App\Http\Controllers\Chef\Main;

use App\Helpers\AppConstants;
use App\Http\Controllers\Controller;
use App\Models\Chef;
use App\Models\ChefTime;
use App\Models\FoodCategory;
use App\Models\Foods;
use App\Models\Region;
use App\Transformers\RegionTransformer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

abstract class HomeControl extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function chef_index()
    {
        $user = $this->User->user();
        $chef = $user->chef;
        $approved_dishes = Foods::where('chef_id',$chef->id)->where('status','Approved')->get();

        foreach ($approved_dishes as $key => $value) {
            $foodcategory_name = FoodCategory::where(['id'=>$value->food_cat_id])->first();
            $approved_dishes[$key]->foodcategory_name = $foodcategory_name->name;
        }

        $pending_dishes = Foods::where('chef_id',$chef->id)->where('status','Pending')->get();
        foreach ($pending_dishes as $key => $value) {
            $foodcategory_name = FoodCategory::where(['id'=>$value->food_cat_id])->first();
            $pending_dishes[$key]->foodcategory_name = $foodcategory_name->name;
        }

        // Food Region drop down start
        $regions = getAllRegions();
        $regionTrans = new RegionTransformer();

        $data = [
            'regions' => $regionTrans->collect($regions),
            'delivery_times' => getDeliveryTimes(),
            // 'food_cats' => $foodCats,
            'approved_dishes' => $approved_dishes,
            'pending_dishes' => $pending_dishes,
        ];

        return $data;
    }

    public function chef_food_cats(Request $request)
    {
        $region= $request->validate([
            'region_id' => 'required',
        ]);
        return FoodCategory::where('region_id',$region['region_id'])->get();
    }


    public function chefApplication(Request $request){
        DB::beginTransaction();

        try{
            $user =  auth()->user();
            $request['user_id'] = "$user->id";

            $chef = Chef::where("user_id",$user->id)->first();

            if(!empty($chef)){
                if($chef->status == $this->pendingStatus){
                    return problemResponse("You already applied. Kindly wait for confirmation!" , AppConstants::BAD_REQ_ERR_CODE);
                }

                $oldChef['timesList'] = ChefTime::where('chef_id' , $chef->id)->pluck('id')->toArray();
                $oldChef['id_card'] = $chef->id_card;
                $oldChef['photo'] = $chef->photo;
            }

            $validator = Validator::make( $request->all() ,[
                'user_id' => 'required|string',
                'photo' => 'required|mimetypes:'.imageMimes(),
                'display_photo' => 'required|mimetypes:'.imageMimes(),
                'id_card' => 'required|mimetypes:'.imageMimes().','.docMimes(),
                'social_no' => 'required|string',
                'display_name' => 'required|string',
                // 'dob' => 'required|string',
                'phone' => 'required|string',
                'phone_2' => 'nullable|string',
                'kitchen_address' => 'required',
                'country_id' => 'required|string',
                'state_id' => 'required|string',
                'city_id' => 'required|string',
            ]);

            if($validator->fails()){
                throw new ValidationException($validator);
            }

            $validator2 = Validator::make( $request->all() ,[
                'available_days' => 'required|string',
                'available_from' => 'required|string',
                'available_to' => 'required|string',
            ]);

            if($validator2->fails()){
                throw new ValidationException($validator2);
            }

            $data = $validator->validated();
            $available_data = $validator2->validated();

            $Selfie_image = $request->file('photo');
            $data['photo'] = putFileInPrivateStorage($Selfie_image , $this->chefApplicationSelfieImagePath);
            $data['display_photo'] = putFileInPrivateStorage($Selfie_image , $this->chefApplicationDisplayImagePath);

            if(!empty($id_card_image = $request->file('id_card'))){
                $data['id_card'] = putFileInPrivateStorage($id_card_image , $this->chefApplicationIdFilePath);
            }

            $data['status'] = $this->pendingStatus;

            if(!empty($chef)){
                $data['apply_count'] = $chef->apply_count + 1;
            }
            else{
                $data['apply_count'] = 1;
            }


            $data['comment'] = null;
            if(!empty($chef)){
                $chef->update($data);
            }
            else{
                $chef = Chef::create($data);
            }

            $available_days = explode("," ,$available_data['available_days']);
            foreach($available_days as $day){
                ChefTime::create([
                    "chef_id" => $chef->id,
                    "day" => $day,
                    "from" => $available_data['available_from'],
                    "to" => $available_data['available_to'],
                ]);
            }

            DB::commit();

            try {
                $data['email'] = $user->email;
                $data['subject'] = "Chef Application status";
                $data['message'] = "Your Reguest is being processed you'll be notified soon. Thanks";
                $params['data'] = $data; //optional
                $params['to'] = $data["email"]; //required
                $params['template_type'] = 'markdown';  //default is view
                $params['subject'] = $data["subject"];
                sendMailHelper($params);
            } catch (\Throwable $th) {
                //throw $th;
            }

            if(isset($oldChef)){
                deleteFileFromPrivateStorage($oldChef['photo']."/".$this->chefApplicationSelfieImagePath);
                deleteFileFromPrivateStorage($oldChef['display_photo']."/".$this->chefApplicationDisplayImagePath);
                deleteFileFromPrivateStorage($oldChef['id_card']."/".$this->chefApplicationIdFilePath);
                ChefTime::whereIn('id',$oldChef['timesList'])->delete();
            }
            return validResponse('Request submitted successfully', null , $request);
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
