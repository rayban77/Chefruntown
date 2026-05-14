<?php

namespace App\Http\Controllers\Chef\Main;

use App\Helpers\AppConstants;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Traits\OrderProgress;
use App\Transformers\OrderItemTransformer;
use App\Transformers\RegionTransformer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class OrderControl extends Controller
{
    use OrderProgress;
    public function _index()
    {
        $user = auth()->user();
        $chef = $user->chef;
        $data = OrderItem::whereHas('dish', function ($query) use ($chef) {
            $query->where('chef_id', $chef->id);
        })->orderby("id" , "desc")->paginate(20);
        $dataTrans = new OrderItemTransformer(false , AppConstants::CHEF_USER_TYPE);
        return validResponse('', collect_pagination($dataTrans, $data));
    }

    public function _update(Request $request)
    {
        DB::beginTransaction();
        try {
            $data = $this->validateJsonRequest($request);
            $orderItem = OrderItem::find($data['order_item_id']);
            if ($data['type'] == 1) {
                $msg = 'Order accepted successfully';
                $process = $this->setOrderItemAwaitingConfirmation($orderItem);
            } else {
                $msg = 'Order declined successfully';
                $process = $this->setOrderItemDeclined($orderItem);
                // Notify user and admin and refund user
            }
            if(!$process["success"]){
                $msg = $process["msg"];
                return problemResponse($msg , AppConstants::BAD_REQ_ERR_CODE);
            }
            $orderItem->save();
            DB::commit();
            return validResponse($msg);
        } catch (ValidationException $e) {
            DB::rollback();
            $message = "" . (implode(' ', Arr::flatten($e->errors())));
            return problemResponse($message, AppConstants::BAD_REQ_ERR_CODE, $request);
        } catch (Exception $e) {
            session()->flash('error_msg', $e->getMessage());
            DB::rollback();
            return problemResponse($e->getMessage(), AppConstants::SERVER_ERR_CODE, $request);
        }
    }

    protected function validateJsonRequest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string',
            'order_item_id' => 'required|string|exists:order_items,id',
        ]);

        if ($validator->fails()) {
            session()->flash('errors', $validator->errors());
            throw new ValidationException($validator);
        }
        return $validator->validated();
    }

    protected function markFoodAsReady(Request $request)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'order_item_id' => 'required|string|exists:order_items,id',
            ]);

            if ($validator->fails()) {
                session()->flash('errors', $validator->errors());
                throw new ValidationException($validator);
            }

            $orderItem = OrderItem::find($request['order_item_id']);
            $this->setOrderItemFoodReady($orderItem);
            DB::commit();
            return validResponse("Order Item marked as ready!");
        } catch (ValidationException $e) {
            DB::rollback();
            $message = "" . (implode(' ', Arr::flatten($e->errors())));
            return problemResponse($message, AppConstants::BAD_REQ_ERR_CODE, $request);
        } catch (Exception $e) {
            session()->flash('error_msg', $e->getMessage());
            DB::rollback();
            return problemResponse($e->getMessage(), AppConstants::SERVER_ERR_CODE, $request);
        }
    }
}
