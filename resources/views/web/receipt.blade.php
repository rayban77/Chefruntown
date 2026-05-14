@extends('web.layouts.app' , ['title' => 'Bill Slip'])
@section('content')
    <!--title-bar start-->
    <section class="title-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="left-title-text">
                        <h3>Bill Slip</h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="right-title-text">
                        <ul>
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Bill Slip</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--title-bar end-->

    <!--bill-slip start-->
    <section class="bill-slip">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="bill-container">
                        <div class="new-heading">
                            <h1> Thank you so much for you order</h1>
                            <p>We really appreciate it!</p>
                        </div>
                        <div class="discount-text">
                            <p>Enjoy 30% off your next order with coupon code ORDER30. Enjoy!</p>
                            <img src="images/bill-slip/delivery-icon.svg" alt="">
                        </div>
                        <div class="slip-detail">
                            <div class="slip-left">
                                <p>Order To</p>
                            </div>
                            <div class="slip-right">
                                <p>{{ $user->fname }} {{ $user->lname }}</p>
                            </div>
                        </div>
                        <div class="slip-detail">
                            <div class="slip-left">
                                <p>Order From</p>
                            </div>
                            <div class="slip-right">
                                <p>Chefruntown</p>
                            </div>
                        </div>
                        @foreach ($items as $item)
                            <div class="slip-detail">
                                <div class="slip-left">
                                    <p>Meal</p>
                                </div>
                                <div class="slip-right">
                                    <p>{{ $item->dish->name }}</p>
                                </div>
                            </div>
                            <div class="slip-detail">
                                <div class="slip-left">
                                    <p>Qty</p>
                                </div>
                                <div class="slip-right">
                                    <p>{{ $item->quantity }}</p>
                                </div>
                            </div>
                        @endforeach
                        <div class="slip-detail">
                            <div class="slip-left">
                                <p>Payment Method</p>
                            </div>
                            <div class="slip-right">
                                <p>{{ $order->payment->method }}</p>
                            </div>
                        </div>
                        <div class="vat">
                            <div class="slip-left">
                                <p>VAT</p>
                            </div>
                            <div class="slip-right">
                                <p>1</p>
                            </div>
                        </div>
                        <div class="tolal">
                            <div class="slip-bill-left">
                                <h5>Total</h5>
                            </div>
                            <div class="slip-bill-right">
                                <p>{{ format_money($order->payment->amount) }}</p>
                            </div>
                        </div>
                        <div class="bar-code">
                            <img src="images/bill-slip/qr-icon.svg" alt="">
                        </div>
                        <button class="print-btn">Print Bill</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--bill-slip end-->
@endsection
