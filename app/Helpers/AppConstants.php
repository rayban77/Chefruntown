<?php


namespace App\Helpers;


class AppConstants
{
    const SERVER_ERR_CODE = 500;
    const BAD_REQ_ERR_CODE = 400;
    const AUTH_ERR_CODE = 401;
    const NOT_FOUND_CODE = 404;
    const VALIDATION_ERR_CODE = 406;
    const GOOD_REQ_CODE = 200;
    const DEFAULT_USER_TYPE = "USER"; // represents "Student"
    const ADMIN_USER_TYPE = "ADMIN";// represents "Admin"
    const CHEF_USER_TYPE = "CHEF";// represents "Chef"
    const DELIVERY_AGENT_USER_TYPE = "DELIVERY";// represents "Delivery Agent"
    const AUTH_TOKEN_EXP = 60; // auth otp token expiry in minutes
    const OTP_DEFAULT_LENGTH = 7;
    const MAX_PROFILE_PIC_SIZE = 2048;

    const MALE = 'Male';
    const FEMALE = 'Female';
    const OTHERS = 'Others';

    const PAGINATION_VAL = 20;

    const PENDING_TRANSACTION = 0;
    const SUCCESSFUL_TRANSACTION = 1;
    const FAILED_TRANSACTION = 2;
    const CANCELLED_TRANSACTION = 3;
    const DEBIT_TRANSACTION = 0;
    const CREDIT_TRANSACTION = 1;
    const GG_PROVIDER = 'google';
    const FB_PROVIDER = 'facebook';


    const STRIPE_PAYMENT = 'Stripe';
    const PAYPAL_PAYMENT = 'Paypal';
    const PAYSTACK_PAYMENT = 'Paystack';
    const WALLET_PAYMENT = 'Wallet';

    const DISH_PROGRESS_ORDER_RECEIVED = "order_received";
    const DISH_PROGRESS_AWAITING_CONFIRMATION = "awaiting_confirmation";
    const DISH_PROGRESS_FOOD_READY = "food_ready";
    const DISH_PROGRESS_PICKED_UP = "picked_up";
    const DISH_PROGRESS_FOOD_DELIVERED = "food_delivered";
    const DISH_PROGRESS_DELIVERY_CONFIRMED = "delivery_confirmed";
    const DISH_PROGRESS_PROCESS_COMPLETE = "process_complete";
    const DISH_PROGRESS_ORDER_DECLINED = "order_declined";
    const DISH_PROGRESS_ORDER_CANCELLED = "order_cancelled";
    

    const DISH_ORDER_PENDING = 0;
    const DISH_ORDER_RECEIVED = 1;
    const DISH_AWAITING_CONFIRMATION = 2;
    const DISH_FOOD_READY = 3;
    const DISH_PICKED_UP = 4;
    const DISH_FOOD_DELIVERED = 5;
    const DISH_DELIVERY_CONFIRMED = 6;
    const DISH_PROCESS_COMPLETE = 7;
    const DISH_ORDER_DECLINED = 8;
    const DISH_ORDER_CANCELLED = 9;


    const STATUS_ACTIVE = 1;
    const STATUS_PENDING = 0;


    public static function ignoreApiKeysLog()
    {
        return ['token', '_token', 'password', 'auth_token', 'verified', 'registered'];
    }
}
