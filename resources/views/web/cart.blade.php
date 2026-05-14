@extends('web.layouts.app' , ['title' => 'My Cart'])
@section('content')
	<!--title-bar start-->
	<section class="title-bar">
		<div class="container">
			<div class="row">
				<div class="col-md-6">
					<div class="left-title-text">
					<h3>Cart</h3>
					</div>
				</div>
				<div class="col-md-6">
					<div class="right-title-text">
						<ul>
							<li class="breadcrumb-item"><a href="index.html">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">My Cart</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--title-bar end-->
    <!--partners start-->
    @php
        if($items->count() > 0){
            $show = true;
        }
        else{
            $show = false;
        }
    @endphp
	<section class="all-partners">
		<div class="container">
			<div class="row {{ $show == true ? '' : 'd-none'}}" id="has_cart_items">
				<div class="col-lg-8 col-md-8">
					<div class="my-checkout">
						<div class="table-responsive">
							<table class="table  table-bordered">
								<thead>
									<tr>
										<td class="td-heading"><span class="cart_count"></span> Meal(s)</td>
										<td class="td-heading">Qty</td>
										<td class="td-heading">Price</td>
										<td class="td-heading">Action</td>
									</tr>
								</thead>
								<tbody>
									@foreach ($items as $item)
                                        @include('web.fragments.cart_item_row' , ['item' => $item , 'dish' => $item->dish])
                                    @endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<div class="col-lg-4 col-md-4">
					<div class="your-order mt-0 md-mt-3">
						<h4>Your Order</h4>
						<div class="order-d">
							<div class="item-dt-left">
								<span>Original Total</span>
							</div>
							<div class="item-dt-right">
								<p class="cart_price">{{ format_money($cart->price) }}</p>
							</div>
                        </div>
                        <div class="order-d">
							<div class="item-dt-left">
								<span>Discount</span>
							</div>
							<div class="item-dt-right">
								<p class="cart_discount">{{ format_money($cart->discount) }}</p>
							</div>
						</div>
						<div class="order-d">
							<div class="item-dt-left">
								<span>Promocode <a href="#">(Natto50)</a></span>
							</div>
							<div class="item-dt-right">
								<p>- $11.00</p>
							</div>
						</div>
						<div class="order-d">
							<div class="item-dt-left">
								<span>Taxes</span>
							</div>
							<div class="item-dt-right">
								<p>$0.00</p>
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
						<div class="total-bill">
							<div class="total-bill-text">
								<h5>Total</h5>
							</div>
							<div class="total-bill-payment">
								<p class="cart_total">{{ format_money($cart->total) }}</p>
							</div>
						</div>
                    </div>
                    <div class="promocode">
						<h4>Promocode</h4>
						<form>
							<input class="coupon-input" name="newsletter" type="text" placeholder="Enter promo code">
							<div class="subscribe-btn">
								<div class="s-n-btn">
									<button class="promocode-btn">Apply</button>
								</div>
							</div>
						</form>
					</div>
					<div class="checkout-btn">
						<a href="{{ route('cart.checkout') }}"><button type="submit" class="chkout-btn btn-link">Checkout Now</button></a>
					</div>
				</div>
            </div>
            <div class="row {{ $show == false ? '' : 'd-none'}}" id="no_cart_item">
                <div class="text-center">
                    No cart items
                </div>
            </div>
		</div>
	</section>
	<!--partners end-->
@endsection
