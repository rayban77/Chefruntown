<?php

namespace App\Models;

use App\Helpers\AppConstants;
use App\Traits\Constants;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use Constants;

    protected $guarded = [];

    public function getStatus()
    {
        switch ($this->status) {
            case AppConstants::DISH_ORDER_PENDING:
                return 'Pending';
            case AppConstants::DISH_ORDER_RECEIVED:
                return 'Received';
            case AppConstants::DISH_ORDER_DECLINED:
                return 'Declined';
            case AppConstants::DISH_ORDER_CANCELLED:
                return 'Cancelled';
            case AppConstants::DISH_AWAITING_CONFIRMATION:
                return 'Confirmed';
            case AppConstants::DISH_FOOD_READY:
                return 'Food Ready';
            case AppConstants::DISH_FOOD_DELIVERED:
                return 'Delivered';
            default:
                return "Processing";
        }
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function dish()
    {
        return $this->belongsTo(Foods::class);
    }

    public function currentStage($role = null)
    {
        $stages = $this->getStages($role);
        $stages = array_reverse($stages);
        foreach ($stages as $stage) {
            if ($stage["active"]) return $stage;
        }
    }

    public function getStages($role = null)
    {
        $orderStatus = $this->status;
        $stages = [];
        $value = $this->stages;
        $rawStages = !empty($value) ? unserialize($value) : [];
        $rawStages = empty($rawStages) ? [] : $rawStages;
        $user = auth()->user();

        if (empty($role)) {
            if ($user->id == $this->order->user_id) {
                $role = AppConstants::DEFAULT_USER_TYPE;
            } else {
                $role = $user->role;
            }
        }
        // dd($value);

        foreach ($rawStages  as $key => $stage) {
            // dump($stage);
            // dump(in_array($role , $stage["visible_to"]));
            if (in_array($role, $stage["visible_to"])) {
                $stages[$key] = $stage;
            }
        }



        if (!in_array($orderStatus, [
            AppConstants::DISH_ORDER_DECLINED,
            AppConstants::DISH_ORDER_CANCELLED
        ])) {
            unset($stages[AppConstants::DISH_PROGRESS_ORDER_CANCELLED]);
            unset($stages[AppConstants::DISH_PROGRESS_ORDER_DECLINED]);
        } else {
            if (!in_array($user->role, [AppConstants::ADMIN_USER_TYPE])) {
                if ($orderStatus == AppConstants::DISH_ORDER_DECLINED) {
                    unset($stages[AppConstants::DISH_PROGRESS_ORDER_CANCELLED]);
                }
                if ($orderStatus == AppConstants::DISH_ORDER_CANCELLED) {
                    unset($stages[AppConstants::DISH_PROGRESS_ORDER_DECLINED]);
                }
            }
        }

        // dd($stages);

        return $stages;
    }

    public function setStagesAttribute($value)
    {
        $this->attributes["stages"] = serialize($value);
    }
}
