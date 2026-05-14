<?php

namespace App\Traits;

use App\Helpers\AppConstants;
use App\Models\OrderItem;
use App\Models\User;

trait OrderProgress
{
    use Methods;
    private function setStage(OrderItem $orderItem, $status, User $user)
    {
        return getDishProgress("Update", unserialize($orderItem->stages), $status, $user);
    }


    public function setOrderItemReceived(OrderItem $orderItem, User $user = null)
    {
        $user = $user ?? auth()->user();
        $authorized_ids = [$orderItem->user_id];
        if (!in_array($user->id, $authorized_ids)) {
            return [
                "success" => false,
                "msg" => "You are not authorized to perform this action!"
            ];
        }
        $status = AppConstants::DISH_PROGRESS_ORDER_RECEIVED;
        $stages = $this->setStage($orderItem, $status, $user);
        $statusInt = $stages[$status]["id"] ?? AppConstants::DISH_ORDER_RECEIVED;
        $orderItem->update(
            [
                "stages" => $stages,
                "status" => $statusInt,
            ]
        );
        return [
            "success" => true,
            "msg" => "Order item set as received!"
        ];
    }

    public function setOrderItemAwaitingConfirmation(OrderItem $orderItem, User $user = null)
    {
        $user = $user ?? auth()->user();
        $authorized_ids = [optional($orderItem->dish)->chef_id]; //Chef id
        if (!in_array(optional($user->chef)->id, $authorized_ids)) {
            return [
                "success" => false,
                "msg" => "You are not authorized to perform this action!"
            ];
        }
        $status = AppConstants::DISH_PROGRESS_AWAITING_CONFIRMATION;
        $stages = $this->setStage($orderItem, $status, $user);
        $statusInt = $stages[$status]["id"] ?? AppConstants::DISH_AWAITING_CONFIRMATION;
        $orderItem->update(
            [
                "stages" => $stages,
                "status" => $statusInt,
            ]
        );
        return [
            "success" => true,
            "msg" => "Order item set as awaiting confirmation!"
        ];
    }


    public function setOrderItemFoodReady(OrderItem $orderItem, User $user = null)
    {
        $user = $user ?? auth()->user();
        $authorized_ids = [optional($orderItem->dish)->chef_id]; //Chef id
        if (!in_array(optional($user->chef)->id, $authorized_ids)) {
            return [
                "success" => false,
                "msg" => "You are not authorized to perform this action!"
            ];
        }
        $status = AppConstants::DISH_PROGRESS_FOOD_READY;
        $stages = $this->setStage($orderItem, $status, $user);
        $statusInt = $stages[$status]["id"] ?? AppConstants::DISH_FOOD_READY;
        $orderItem->update(
            [
                "stages" => $stages,
                "status" => $statusInt,
            ]
        );
        return [
            "success" => true,
            "msg" => "Order item set as food ready!"
        ];
    }

    public function setOrderItemPickedUp(OrderItem $orderItem, User $user = null)
    {
        $user = $user ?? auth()->user();
        $authorized_ids = [];
        if ($this->deliveryAgentRule($user)) {
            array_push($authorized_ids, $user->id);
        }
        if (!in_array($user->id, $authorized_ids)) {
            return [
                "success" => false,
                "msg" => "You are not authorized to perform this action!"
            ];
        }
        $status = AppConstants::DISH_PROGRESS_PICKED_UP;
        $stages = $this->setStage($orderItem, $status, $user);
        $statusInt = $stages[$status]["id"] ?? AppConstants::DISH_PICKED_UP;
        $now = now();
        $orderItem->update(
            [
                "stages" => $stages,
                "status" => $statusInt,
                "pickup_date" => $now,
                "pickup_metadata" => serialize([
                    "timestamp" => $now,
                    "ip_address" => time(),
                ])
            ]
        );
        return [
            "success" => true,
            "msg" => "Order item set as picked up!"
        ];
    }

    public function setOrderItemDelivered(OrderItem $orderItem, User $user = null)
    {
        $user = $user ?? auth()->user();
        $authorized_ids = [];
        if ($this->deliveryAgentRule($user)) {
            array_push($authorized_ids, $user->id);
        }
        if (!in_array($user->id, $authorized_ids)) {
            return [
                "success" => false,
                "msg" => "You are not authorized to perform this action!"
            ];
        }
        $status = AppConstants::DISH_PROGRESS_FOOD_DELIVERED;
        $stages = $this->setStage($orderItem, $status, $user);
        $statusInt = $stages[$status]["id"] ?? AppConstants::DISH_FOOD_DELIVERED;
        $now = now();
        $orderItem->update(
            [
                "stages" => $stages,
                "status" => $statusInt,
                "delivery_date" => $now,
                "delivery_metadata" => serialize([
                    "timestamp" => $now,
                    "ip_address" => time(),
                ])
            ]
        );
        return [
            "success" => true,
            "msg" => "Order item set as delivered!"
        ];
    }

    public function setOrderItemDeliveryConfirmed(OrderItem $orderItem, User $user = null)
    {
        $user = $user ?? auth()->user();
        $authorized_ids = [];

        if (!in_array($user->id, $authorized_ids)) {
            return [
                "success" => false,
                "msg" => "You are not authorized to perform this action!"
            ];
        }
        $status = AppConstants::DISH_PROGRESS_DELIVERY_CONFIRMED;
        $stages = $this->setStage($orderItem, $status, $user);
        $statusInt = $stages[$status]["id"] ?? AppConstants::DISH_DELIVERY_CONFIRMED;
        $orderItem->update(
            [
                "stages" => $stages,
                "status" => $statusInt,
                "delivery_confirm_date" => now(),
            ]
        );
        return [
            "success" => true,
            "msg" => "Order item set as delivery confirmed!"
        ];
    }

    public function setOrderItemDeclined(OrderItem $orderItem, User $user = null)
    {
        $user = $user ?? auth()->user();
        $authorized_ids = [optional($orderItem->dish)->chef_id]; //Chef id
        if (!in_array(optional($user->chef)->id, $authorized_ids)) {
            return [
                "success" => false,
                "msg" => "You are not authorized to perform this action!"
            ];
        }
        $status = AppConstants::DISH_PROGRESS_ORDER_DECLINED;
        $stages = $this->setStage($orderItem, $status, $user);
        $statusInt = $stages[$status]["id"] ?? AppConstants::DISH_ORDER_DECLINED;
        $orderItem->update(
            [
                "stages" => $stages,
                "status" => $statusInt,
            ]
        );
        return [
            "success" => true,
            "msg" => "Order item set as declined!"
        ];
    }

    public function setOrderItemCancelled(OrderItem $orderItem, User $user = null)
    {
        $user = $user ?? auth()->user();
        $authorized_ids = [$orderItem->user_id];
        if (!in_array($user->id, $authorized_ids)) {
            return [
                "success" => false,
                "msg" => "You are not authorized to perform this action!"
            ];
        }
        $status = AppConstants::DISH_PROGRESS_ORDER_CANCELLED;
        $stages = $this->setStage($orderItem, $status, $user);
        $statusInt = $stages[$status]["id"] ?? AppConstants::DISH_ORDER_CANCELLED;
        $orderItem->update(
            [
                "stages" => $stages,
                "status" => $statusInt,
            ]
        );        return [
            "success" => true,
            "msg" => "Order item set as cancelled!"
        ];
    }
}
