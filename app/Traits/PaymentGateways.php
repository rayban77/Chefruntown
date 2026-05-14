<?php

namespace App\Traits;

use App\Helpers\AppConstants;
use App\Mail\NewInvestment;
use App\Mail\NewNotification;
use App\Mail\NewStakeCard;
use App\Mail\NewTransaction;
use App\Mail\NewWithdrawal;
use App\Models\Payment;
use App\Models\User;
use App\Models\UserTransaction;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Omnipay\Omnipay;

trait PaymentGateWays
{
    public function processStripe(Request $request, User $user = null)
    {
        try {
            if ($request->input('stripeToken')) {

                $gateway = Omnipay::create('Stripe');
                //$gateway->setApiKey('sk_test_51HgCjYGxjJAhKGdgjU63zyICWZHOVq0tOIV4IuajdSJKB50XohGxt75jTQos8az9GvHzEaQotVoWTkfhcaujxgy800lIbwcCZH');

                $token = $request->input('stripeToken');

                $response = $gateway->purchase([
                    'amount' => $request->input('amount'),
                    'currency' => 'USD',
                    'token' => $token,
                ])->send();

                if ($response->isSuccessful()) {
                    // payment was successful: insert transaction data into the database
                    $data = $response->getData();
                    //dd($data);
                    $payment = Payment::create([
                        "user_id" => !empty($user) ? $user->id : auth()->id(),
                        "reference" =>  $data['id'],
                        "amount" => $data['amount'] / 100,
                        "currency" => "USD",
                        "method" => AppConstants::STRIPE_PAYMENT,
                        "status" => AppConstants::SUCCESSFUL_TRANSACTION,
                    ]);

                    return [
                        'success' => true,
                        'msg' => "Payment successful",
                        "payment" => $payment,
                    ];
                } else {
                    return [
                        'success' => false,
                        'msg' => $response->getMessage(),
                    ];
                }
            }
            return [
                'success' => false,
                'msg' => "Couldn`t verify payment!",
            ];
        } catch (Exception $e) {
            // dd($e);
            return [
                'success' => false,
                'msg' => "Couldn`t verify payment!",
            ];
        }
    }

    private function paymentRef()
    {
        $code = getRandomToken(8);
        $check = Payment::where("reference", $code)->count();
        if ($check > 0) {
            return $this->paymentRef();
        }
        return $code;
    }

    public function processWalletCheckout(Request $request, User $user = null)
    {
        try {
            $user = !empty($user) ? $user : auth()->user();
            $amount = $request["amount"];
            $charge = withdrawFromUserWallet($user, $amount);
            if ($charge["success"]) {
                //dd($data);
                $payment = Payment::create([
                    "user_id" => $user->id,
                    "reference" =>  strtoupper($this->paymentRef()),
                    "amount" => $amount,
                    "currency" => "USD",
                    "method" => AppConstants::WALLET_PAYMENT,
                    "status" => AppConstants::SUCCESSFUL_TRANSACTION,
                ]);

                return [
                    'success' => true,
                    'msg' => "Payment successful",
                    "payment" => $payment,
                ];
            }
            return [
                'success' => false,
                'msg' => $charge["msg"],
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'msg' => "Couldn`t process payment!",
            ];
        }
    }
}
