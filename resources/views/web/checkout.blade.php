@extends('web.layouts.app' , ['title' => 'Order Checkout'])
@section('content')
    <!--title-bar start-->
    <section class="title-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="left-title-text">
                        <h3>Checkout</h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="right-title-text">
                        <ul>
                            <li class="breadcrumb-item"><a href="{{ route('homepage') }}">Home</a></li>
                            <li class="breadcrumb-item active"><a href="{{ route('cart.items') }}">My Cart</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--title-bar end-->
    <!--partners start-->
    <section class="all-partners">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8">
                    <div class="right-address">
                        <h4>Select Address</h4>
                        <div class="row">
                            @foreach ($my_addresses as $address)
                                <div class="col-12">
                                    @include('web.fragments.address_card_item' , ['classes' => 'pl-2 pr-2 mb-2' , 'address'
                                    => $address])
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="checkout-details">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="about-checkout">
                                    <img src="images/checkout/icon-1.svg" alt="">
                                    <h4>Your Information is Safe</h4>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut iaculis at metus vitae
                                        porta.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="about-checkout">
                                    <img src="images/checkout/icon-2.svg" alt="">
                                    <h4>Secure Checkout</h4>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut iaculis at metus vitae
                                        porta.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="note">
                        <p><span>Note :</span>Order cancel in 5 minutes. Ut iaculis at metus vitae porta.</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="your-order mt-3">
                        <h4>Order Summary</h4>
                        @foreach ($items as $item)
                            <div class="order-d">
                                <div class="item-dt-left">
                                    <span>{{ $item->dish->name }}</span>
                                    <p>{{ $item->quantity }} X {{ $item->dish->getFormattedPrice() }}</p>
                                </div>
                                <div class="item-dt-right">
                                    <p>{{ format_money($item->getPrice(), 0) }}</p>
                                </div>
                            </div>
                        @endforeach
                        <div class="order-d">
                            <div class="item-dt-left">
                                <span>Item Total</span>
                            </div>
                            <div class="item-dt-right">
                                <p>{{ format_money($cart->price) }}</p>
                            </div>
                        </div>

                        <div class="order-d">
                            <div class="item-dt-left">
                                <span>Taxes</span>
                            </div>
                            <div class="item-dt-right">
                                <p>$2.00</p>
                            </div>
                        </div>
                        <div class="order-d">
                            <div class="item-dt-left">
                                <span>Delivery Charges</span>
                            </div>
                            <div class="item-dt-right">
                                <p>Free</p>
                            </div>
                        </div>
                        <div class="order-d">
                            <div class="item-dt-left">
                                <span>Your Saving</span>
                            </div>
                            <div class="item-dt-right">
                                <p>{{ format_money($cart->discount) }}</p>
                            </div>
                        </div>
                        <div class="total-bill">
                            <div class="total-bill-text">
                                <h5>Total</h5>
                            </div>
                            <div class="total-bill-payment">
                                <p>{{ format_money($cart->total) }}</p>
                            </div>
                        </div>
                    </div>



<<<<<<< HEAD
					<div class="right-payment-method mt-4">
						<h4>Payment Method</h4>
						<div class="single-payment-method d-none">
							<div class="payment-method-name">
								<div class="custom-control custom-radio">
									<input type="radio" id="cashon" name="paymentmethod" value="cash" class="custom-control-input">
									<label class="custom-control-label" for="cashon">Cash On Delivery</label>
								</div>
							</div>
							<div class="payment-method-details" data-method="cash" style="">
								<p>Cash on delivery (COD) available. Card/Net banking acceptance subject to device availability.</p>
							</div>
						</div>
						<div class="single-payment-method">
							<div class="payment-method-name">
								<div class="custom-control custom-radio">
									<input type="radio" id="wallet_payment" name="paymentmethod" value="wallet_payment" class="custom-control-input">
									<label class="custom-control-label" for="wallet_payment">Pay From Wallet</label>
								</div>
							</div>
							<div class="payment-method-details" data-method="wallet_payment">
								<form method="POST" action="{{ route('charge') }}">@csrf
									<input type="hidden" name="address" value="" class="selected_address" required >
									<div class="form-group text-center">
										Available Balance: {{ getWalletBalance(auth()->user()) }}
									</div>
									<div class="checkout-btn">
										<button type="submit" class="chkout-btn btn-link">Pay</button>
									</div>
									</div>

								</form>
							</div>
						</div>
						<div class="single-payment-method">
							<div class="payment-method-name">
								<div class="custom-control custom-radio">
									<input type="radio" id="stripe_payment" name="paymentmethod" value="stripe_payment" class="custom-control-input">
									<label class="custom-control-label" for="stripe_payment">Credit/Debit Card</label>
								</div>
							</div>
							<div class="payment-method-details" data-method="stripe_payment" >
								<form  id="stripe_payment-form" method="POST" action="{{ route('charge') }}">@csrf
									<input type="hidden" name="address" value="" class="selected_address" required >
									<div class="form-group">
=======
                    <div class="right-payment-method mt-4">
                        <h4>Payment Method</h4>
                        {{-- <div class="single-payment-method d-none">
                            <div class="payment-method-name">
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="cashon" name="paymentmethod" value="cash"
                                        class="custom-control-input">
                                    <label class="custom-control-label" for="cashon">Cash On Delivery</label>
                                </div>
                            </div>
                            <div class="payment-method-details" data-method="cash" style="">
                                <p>Cash on delivery (COD) available. Card/Net banking acceptance subject to device
                                    availability.</p>
                            </div>
                        </div> --}}
                       
                        <div class="single-payment-method">
                            <div class="payment-method-name">
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="stripe_payment" name="paymentmethod" value="stripe_payment"
                                        class="custom-control-input">
                                    <label class="custom-control-label" for="stripe_payment">Credit/Debit Card</label>
                                </div>
                            </div>
                            <div class="payment-method-details" data-method="stripe_payment">
                                <form id="stripe_payment-form" method="POST" action="{{ route("cart.charge" , ["method" => "stripe"]) }}"
                                    class="checkout_proceed_form">@csrf
                                    <input type="hidden" name="address" value="" class="selected_address" required>
                                    <div class="form-group">
>>>>>>> 0c98417d17343ace42964fabd511e69b7a331820
                                        <div id="stripe_card-element"></div>
                                        <!-- Used to display form errors. -->
                                        <div id="stripe_card-errors" role="alert"></div>
                                    </div>
                                    <div class="checkout-btn">
                                        <button type="submit" class="chkout-btn btn-link">Pay</button>
                                    </div>
                                    <input type="hidden" name="paymentMethodId" id="paymentMethodId">
                                </form>
                            </div>
                        </div>
                        <div class="single-payment-method">
                            <div class="payment-method-name">
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="wallet_payment" name="paymentmethod" value="wallet_payment"
                                        class="custom-control-input">
                                    <label class="custom-control-label" for="wallet_payment">Pay From Wallet</label>
                                </div>
                            </div>
                            <div class="payment-method-details" data-method="wallet_payment">
                                <form method="POST" action="{{ route("cart.charge" , ["method" => "wallet"]) }}" class="checkout_proceed_form">@csrf
                                    <input type="hidden" name="address" value="" class="selected_address" required>
                                    <div class="form-group text-center">
                                        Available Balance: {{ getWalletBalance(auth()->user()) }}
                                    </div>
                                    <div class="checkout-btn">
                                        <button type="submit" class="chkout-btn btn-link">Pay</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- <div class="single-payment-method">
                            <div class="payment-method-name">
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="paypal_payment" name="paymentmethod" value="paypal_payment"
                                        class="custom-control-input">
                                    <label class="custom-control-label" for="paypal_payment">Pay with Paypal</label>
                                </div>
                            </div>
                            <div class="payment-method-details" data-method="paypal_payment">
                                <form method="POST" action="#">@csrf
                                    <input type="hidden" name="address" value="" class="selected_address" required>
                                    <div class="checkout-btn">
                                        <a href="{{ route('make.payment') }}"><img
                                                src="{{ asset('asset/icons/paypal.svg') }}" alt=""></a>
                                    </div>
                                </form>
                            </div>
                        </div> --}}
                    </div>
                    <br>&nbsp;
                </div>
            </div>
        </div>
    </section>
    <!--partners end-->
@endsection

@section('script')
    <script>
        $(".checkout_proceed_form").on("submit", function(e) {
            let form = $(this);
            let selected_address = form.find(".selected_address").val();
            if (selected_address.trim() == "") {
                e.preventDefault();
                errorMsg("Error", "No delivery address selected!");
            }
        })

    </script>
@endsection
