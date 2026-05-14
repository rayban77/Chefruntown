@extends('chef.layouts.app' , ['title' => 'My Account' , 'activePage' => 'account'])
@section('content')

        <div id="tab-2" class="dash__tabs fl">
            <div class="dash__content">
                <h1 class="dash__tabs--headings">Account</h1>

                <div class="row">
                    {{-- <div class="col-lg-6">
                        <div class="dash__tabs--boxs" data-ripple>
                            <h3 class="dash__tabs--boxs-heading">All Earnings</h3>
                            <p class="dash__tabs--boxs-amount">$ 5,350,000.00</p>
                            <p class="dash__tabs--boxs-percentage">$ 5,350,000.00 <i class="fal fa-arrow-up"></i>
                            </p>
                            <i class="fad fa-usd-circle dash__tabs--boxs-icons dash__tabs--boxs-icons-1"></i>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <a href="#transcation2">
                            <div class="dash__tabs--boxs dash__tabs--boxs-1" data-ripple>
                                <h3 class="dash__tabs--boxs-heading">Invoices pending</h3>
                                <p class="dash__tabs--boxs-amount">$ 5,350,000.00</p>
                                <p class="dash__tabs--boxs-percentage">$ 5,350,000.00 <i
                                        class="fal fa-arrow-up"></i>
                                </p>
                                <i class="fad fa-inbox dash__tabs--boxs-icons dash__tabs--boxs-icons-1"></i>
                            </div>
                        </a>
                    </div> --}}

                    <div class="col-lg-12">
                        <div class="dash__tabs--boxs dash__tabs--boxs-4" data-ripple>
                            <h3 class="dash__tabs--boxs-heading">E-Wallet</h3>
                            <p class="dash__tabs--boxs-amount">$ 10,000,000.00</p>
                            <p class="dash__tabs--boxs-percentage">In progress</p>
                            <i class="fad fa-wallet dash__tabs--boxs-icons dash__tabs--boxs-icons-2"></i>
                        </div>
                    </div>


                    {{-- <div class="col-lg-6">
                        <div class="dash__tabs--boxs dash__tabs--boxs-3" data-ripple
                            onclick="UIController.foodTab()">
                            <h3 class="dash__tabs--boxs-heading">My orders</h3>
                            <p class="dash__tabs--boxs-amount">3 Orders</p>
                            <p class="dash__tabs--boxs-percentage">5 Delivered</p>
                            <i class="fad fa-utensils dash__tabs--boxs-icons dash__tabs--boxs-icons-2"></i>
                        </div>
                    </div> --}}
                </div>

                @include('chef.fragments.recent_transactions' , ['title' => "Transcations", 'transactions' => $transactions])
               

            </div>
        </div>
@stop
