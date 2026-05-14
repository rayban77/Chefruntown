<?php

namespace App\Http\Controllers\DeliveryAgent\Web;

use App\Helpers\AppConstants;
use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Traits\OrderProgress;
use App\Transformers\OrderItemTransformer;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use OrderProgress;
    public function index(Request $request)
    {
        $user = auth()->user();
        $agent = $user->agent;
        $status = $request->status;

        $builder = OrderItem::whereHas('dish');
        if ($status == "processing") {
            $builder = $builder->where("status", "=", AppConstants::DISH_PICKED_UP)
                ->where("delivery_agent_id", $agent->id);
        } elseif ($status == "completed") {
            $builder = $builder->where("status", "=", AppConstants::DISH_FOOD_DELIVERED)
                ->where("delivery_agent_id", $agent->id);
        } else {
            $builder = $builder->where("status", "=", AppConstants::DISH_FOOD_READY)
                ->where("delivery_agent_id", null);
        }

        $orderItems = $builder->orderby("id", "desc")->paginate(20);
        $userRole = AppConstants::DELIVERY_AGENT_USER_TYPE;
        $pickupStatus = AppConstants::DISH_PICKED_UP - 1;
        $deliverStatus = AppConstants::DISH_FOOD_DELIVERED - 1;
        $orderItems->appends($request->query());
        return view(
            "delivery_agent.orders.index",
            [
                "orderItems" => $orderItems,
                "role" => $userRole,
                "pickupStatus" => $pickupStatus,
                "deliverStatus" => $deliverStatus,
                "pageTitle" => strtoupper("$status orders"),
                "query" => $request->all()
            ]
        );
    }


    public function markAsPickedUp(OrderItem $orderItem)
    {
        $process = $this->setOrderItemPickedUp($orderItem);
        if (!$process["success"]) {
            return back()->with("error_msg", $process["msg"]);
        }
        return back()->with("success_msg", $process["msg"]);
    }

    public function markAsDelivered(Request $request)
    {
        $data = $request->validate([
            "order_item_id" => "required|string|exists:order_items,id",
            "reference_no" => "required|string"
        ]);
        $orderItem = OrderItem::where("id", $data["order_item_id"])->first();
        if (strtolower($data["reference_no"]) != strtolower($orderItem->reference_no)) {
            return back()->with("error_msg", "Invalid reference number provided. Kindly check again and retry!");
        }
        $process = $this->setOrderItemDelivered($orderItem);
        if (!$process["success"]) {
            return back()->with("error_msg", $process["msg"]);
        }
        return back()->with("success_msg", $process["msg"]);
    }
}


// 1609253188-1