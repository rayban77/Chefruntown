<?php

use App\Models\UserTransaction;
use App\Helpers\AppConstants;

if (!function_exists('getWalletBalance')) {
    function getWalletBalance($user = null, bool $format_money = true)
    {
        is_null($user) ? $user = auth()->user() : $user;
        $wallet = $user->wallet;
        if ($format_money) {
            return format_money($wallet, 2);
        }
        return $wallet;
    }
}



if (!function_exists('addToUserWallet')) {
    function addToUserWallet($user = null, $amount, $payment_id)
    {
        is_null($user) ? $user = auth()->user() : $user;
        $user->update(['wallet' => $user->wallet += $amount]);
        UserTransaction::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'type' => AppConstants::CREDIT_TRANSACTION,
            'method' => AppConstants::STRIPE_PAYMENT,
            'payment_id' => $payment_id,
        ]);
        return [
            'success' => true,
            'msg' => 'Funded successfully'
        ];
    }
}


if (!function_exists('withdrawFromUserWallet')) {
    function withdrawFromUserWallet($user = null, $amount)
    {
        is_null($user) ? $user = auth()->user() : $user;

        $wallet = $user->wallet;
        if ($wallet >= $amount) {
            $user->update(['wallet' => $user->wallet -= $amount]);
            UserTransaction::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'type' => AppConstants::CREDIT_TRANSACTION,
                'method' => AppConstants::STRIPE_PAYMENT,
                // 'withdrawal_id' => $payment_id,
            ]);
            return [
                'success' => true,
                'msg' => 'Withdrawal successfully!'
            ];
        }
        return [
            'success' => false,
            'msg' => 'Insufficient funds!'
        ];
    }
}
