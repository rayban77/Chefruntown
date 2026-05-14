<?php


namespace App\Transformers;

use App\Helpers\AppConstants;
use App\Models\OrderItem;
use App\Models\User;

class OrderItemTransformer
{
    private $previewOnly;
    private $role;
    public function __construct($previewOnly = false , $role = null)
    {
        $this->previewOnly = $previewOnly;
        $this->role = $role;
    }


    public function transform(OrderItem $orderItem)
    {
        // $s = getDishProgress("Update" , $orderItem->stages , AppConstants::DISH_PROGRESS_AWAITING_CONFIRMATION );
        // // dd($s);
        // $orderItem->update(["stages" => $s]);
        // dd($orderItem);
        $dishTrans = new DishTransformer();
        $userTrans = new UserTransformer();
        $orderTrans = new OrderTransformer();

        return [
            "id" => $orderItem->id,
            "user" => $userTrans->transform($orderItem->order->user),
            "dish" => $dishTrans->transform($orderItem->dish , true),
            "order" => $orderTrans->transform($orderItem->order),
            "price" => $orderItem->price,
            "price_f" => format_money($orderItem->price , 0 ),
            "discount" => $orderItem->discount,
            "quantity" => $orderItem->quantity,
            "extra" => $orderItem->extra,
            "user_comment" => $orderItem->user_comment,
            "chef_comment" => $orderItem->chef_comment,
            "start_time" => $orderItem->start_time,
            "delivery_time" => $orderItem->delivery_time,
            "status_int" => $orderItem->status,
            "status" => $orderItem->getStatus(),
            "stages" => $orderItem->getStages($this->role),
            "created_at" => $orderItem->created_at,
        ];
    }

    public function collect($collection)
    {
        $transformer = new OrderItemTransformer();
        return collect($collection)->map(function ($model) use ($transformer) {
            return $transformer->transform($model);
        });
    }

    public function userDishes(User $user ,$limit = 20,  $orderBy = "desc"){
        $orderItems = OrderItem::whereHas("order" , function($query) use ($user){
            $query->where("user_id" , $user->id)->with("dish")->with("order")->with("user");
        })->orderby("id" , $orderBy)->paginate($limit);
        return collect_pagination($this , $orderItems);
    }

}
