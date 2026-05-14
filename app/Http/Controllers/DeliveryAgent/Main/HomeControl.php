<?php

namespace App\Http\Controllers\DeliveryAgent\Main;

use App\Http\Controllers\Controller;
use App\Helpers\AppConstants;
use App\Models\DeliveryAgent;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class HomeControl extends Controller
{
    public function agentApplication(Request $request){
        DB::beginTransaction();

        try{
            $user =  auth()->user();
            $request['user_id'] = "$user->id";

            $agent = DeliveryAgent::where("user_id",$user->id)->first();

            if(!empty($agent)){
                if($agent->status == $this->pendingStatus){
                    return problemResponse("You already applied. Kindly wait for confirmation!" , AppConstants::BAD_REQ_ERR_CODE);
                }

                $oldAgent['id_card'] = $agent->id_card;
                $oldAgent['photo'] = $agent->photo;
            }

            $validator = Validator::make( $request->all() ,[
                'user_id' => 'required|string',
                'photo' => 'required|mimetypes:'.imageMimes(),
                'id_card' => 'required|mimetypes:'.imageMimes().','.docMimes(),
                'social_no' => 'required|string',
                'phone' => 'required    |string',
                'phone_2' => 'nullable|string',
                'company_address' => 'required',
                'country_id' => 'required|string',
                'state_id' => 'required|string',
                'city_id' => 'nullable|string',
            ]);

            if($validator->fails()){
                throw new ValidationException($validator);
            }


            $data = $validator->validated();

            $Selfie_image = $request->file('photo');
            $data['photo'] = putFileInStorage($Selfie_image , $this->deliveryAgentApplicationSelfieImagePath);

            if(!empty($id_card_image = $request->file('id_card'))){
                $data['id_card'] = putFileInStorage($id_card_image , $this->deliveryAgentApplicationIdFilePath);
            }

            $data['status'] = $this->pendingStatus;

            if(!empty($chef)){
                $data['apply_count'] = $chef->apply_count + 1;
            }
            else{
                $data['apply_count'] = 1;
            }


            $data['comment'] = null;
            if(!empty($agent)){
                $agent->update($data);
            }
            else{
                $agent = DeliveryAgent::create($data);
            }

            DB::commit();

            if(isset($oldAgent)){
                deleteFileFromStorage($oldAgent['photo']."/".$this->deliveryAgentApplicationSelfieImagePath);
                deleteFileFromStorage($oldAgent['id_card']."/".$this->deliveryAgentApplicationIdFilePath);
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
