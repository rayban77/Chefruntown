<?php

namespace App\Http\Controllers\User\Web;

use App\Helpers\AppConstants;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Traits\Cart;
use App\PayPal;
use App\Service;
use Illuminate\Http\Request;
use Omnipay\Omnipay;
use App\Traits\Constants;
use App\Models\Payment;
use App\Traits\Methods;
use App\Traits\OrderProgress;
use App\Traits\PaymentGateWays;
use Exception;
use Illuminate\Support\Facades\DB;
use Srmklive\PayPal\Services\ExpressCheckout;

class CartController extends Controller
{
    use Cart, Constants, PaymentGateWays, OrderProgress , Methods;


    public function processCartActions(Request $request)
    {

        if (empty($request['product_id'])) {
            return response()->json(['success' => false, 'msg' => 'Could not validate request!']);
        }
        if (empty($request['quantity'])) {
            $request['quantity'] = 1;
        }
        //dd($request->all());
        $processCart = $this->processCart($request['product_id'], $request['quantity'], $request['plan_id']);
        return response()->json($processCart);
    }


    public function updateQuantity(Request $request)
    {
        if (empty($request['product_id'])) {
            return response()->json(['success' => false, 'msg' => 'Could not validate request!']);
        }
        if (empty($request['quantity'])) {
            return response()->json(['success' => false, 'msg' => 'No quantity provided!']);
        }
        $processCart = $this->updateCartItemQuantity($request['product_id'], $request['quantity']);

        return response()->json($processCart);
    }


    public function items()
    {
        $cart = getUserCart();
        $items = getUserCart()->cartItems;
        return view('web.cart', compact('cart', 'items'));
    }


    public function checkout()
    {
        $cart = getUserCart();
        $items = getUserCart()->cartItems;
        $user = auth('web')->user();
        $my_addresses = $user->addresses;
        return view('web.checkout', compact('cart', 'items', 'my_addresses'));
    }

    public function checkoutSuccess($data)
    {
        $data = decrypt($data);
        $message = $data['msg'];
        $reference = $data['reference'];
        return view('web.checkout_complete', compact('message', 'reference'));
    }

    public function receipt(Order $order)
    {
        $user = $order->user;
        $items = $order->orderItems;
        return view('web.receipt', compact('order', 'items', 'user'));
    }

    public function charge(Request $request)
    {
        DB::beginTransaction();
        $cart = getUserCart();
        $request['amount'] = $cart->total;

        if ($request['amount'] == 0 || $cart->items == 0) {
            alert()->error('No items in cart!');
            return back();
        }
        $paymentMethod = $request["method"];
        if (strtolower($paymentMethod) == strtolower(AppConstants::WALLET_PAYMENT)) {
            $process = $this->processWalletCheckout($request);
        } elseif (strtolower($paymentMethod) == strtolower(AppConstants::STRIPE_PAYMENT)) {
            $process = $this->processStripe($request);
        } else {
            alert()->error('Invalid payment method selected!');
            return back();
        }
        if ($process['success']) {
            try {


                $order = Order::create([
                    'user_id' => auth()->user()->id,
                    'reference_no' => $this->generateOrderRef(),
                    'status' => AppConstants::SUCCESSFUL_TRANSACTION,
                    'payment_id' => $process['payment']->id,
                    'delivery_address_id' => $request->address,
                ]);

                foreach ($cart->cartItems as $key => $item) {
                    $orderItem = OrderItem::create([
                        'user_id' => $order->user_id,
                        'order_id' => $order->id,
                        'dish_id' => $item->dish_id,
                        'price' => $item->price,
                        'discount' => $item->discount,
                        'quantity' => $item->quantity,
                        'extra' => $item->extra,
                        'user_comment' => $item->comment,
                        'status' => AppConstants::DISH_ORDER_PENDING,
                        'reference_no' => "$order->reference_no-($key + 1)",
                    ]);
                    $this->setOrderItemReceived($orderItem);
                    $item->delete();

                    try {
                        $data['email'] = $user->email;
                        $data['subject'] = "Order processed";
                        $data['message'] = "Order proccessed successfully";
                        $params['data'] = $data; //optional
                        $params['to'] = $data["email"]; //required
                        $params['template_type'] = 'markdown';  //default is view
                        $params['subject'] = $data["subject"];
                        sendMailHelper($params);
                    } catch (\Throwable $th) {
                        //throw $th;
                    }
                }

                refreshCart($cart->id);
                DB::commit();
                alert()->success('Payment is successful!');
                return redirect()->route("cart.receipt", $order->id);
            } catch (Exception $e) {
                DB::rollback();
                dd($e->getMessage());
            }
        } else {
            // payment failed: display message to customer
            return $process['msg'];
        }
    }

   

    public function handlePayment(Request $request)
    {
        DB::beginTransaction();
        $cart = getUserCart();
        $items = getUserCart()->cartItems;

        $product = [];
        $product['items'] = [
            [
                'name' => $items,
                'price' => $items,
                'qty' => $items
            ]
        ];

        $product['invoice_id'] = 1;
        $product['invoice_description'] = "Order #{$product['invoice_id']} Bill";
        $product['return_url'] = route('success.payment');
        $product['cancel_url'] = route('cancel.payment');
        $product['total'] = $cart->total;

        $paypalModule = new ExpressCheckout;

        $res = $paypalModule->setExpressCheckout($product);
        $res = $paypalModule->setExpressCheckout($product, true);

        return redirect($res['paypal_link']);
    }

    public function paymentCancel()
    {
        dd('Your payment has been declend. The payment cancelation page goes here!');
    }

    public function paymentSuccess(Request $request)
    {
        $paypalModule = new ExpressCheckout;
        $response = $paypalModule->getExpressCheckoutDetails($request->token);

        if (in_array(strtoupper($response['ACK']), ['SUCCESS', 'SUCCESSWITHWARNING'])) {
            dd('Payment was successfull. The payment success page goes here!');
        }

        dd('Error occured!');
    }
}
