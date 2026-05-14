@extends('chef.layouts.app' , ['title' => '' , 'activePage' => 'home'])
@section('content')

        <div id="tab-0" class="dash__tabs  fl">
            <div class="dash__content">
                <h1 class="dash__tabs--headings">Summary</h1>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="dash__tabs--boxs" data-ripple>
                            <h3 class="dash__tabs--boxs-heading">Earnings</h3>
                            <p class="dash__tabs--boxs-amount">{{ $summary['earnings']['amount'] ?? 0 }}</p>
                            <p class="dash__tabs--boxs-percentage">Completed {{ $summary['earnings']['pending'] ?? 0 }} </p>
                            <p class="dash__tabs--boxs-percentage">Pending {{ $summary['earnings']['completed'] ?? 0 }} </p>

                            <i class="fad fa-user dash__tabs--boxs-icons dash__tabs--boxs-icons-1"></i>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <a href="#transcation1">
                            <div class="dash__tabs--boxs dash__tabs--boxs-1" data-ripple>
                                <h3 class="dash__tabs--boxs-heading">Withdrawals</h3>
                                <p class="dash__tabs--boxs-amount">{{ $summary['withdrawals']['amount'] ?? 0 }}</p>
                                <p class="dash__tabs--boxs-percentage">Completed {{ $summary['withdrawals']['completed'] ?? 0 }}</p>
                                <p class="dash__tabs--boxs-percentage">Pending {{ $summary['withdrawals']['pending'] ?? 0 }}</p>
                                <i class="fad fa-inbox dash__tabs--boxs-icons dash__tabs--boxs-icons-1"></i>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-6">
                        <div class="dash__tabs--boxs dash__tabs--boxs-2 notiFY" data-ripple>
                            <h3 class="dash__tabs--boxs-heading">Inbox</h3>
                            <p class="dash__tabs--boxs-amount">6 Notifications</p>
                            <p class="dash__tabs--boxs-percentage">5 Read</p>
                            <i class="fad fa-envelope dash__tabs--boxs-icons dash__tabs--boxs-icons-2"></i>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="dash__tabs--boxs dash__tabs--boxs-3" data-ripple
                            onclick="UIController.foodTab()">
                            <h3 class="dash__tabs--boxs-heading">My orders</h3>
                            <p class="dash__tabs--boxs-amount">{{ $summary['orders']['total'] ?? 0 }} Orders</p>
                            <p class="dash__tabs--boxs-percentage">Pending {{ $summary['orders']['pending'] ?? 0 }} </p>
                            <i class="fad fa-utensils dash__tabs--boxs-icons dash__tabs--boxs-icons-2"></i>
                        </div>
                    </div>
                </div>

                <canvas id="myChart"></canvas>

                {{-- @include('chef.fragments.recent_transactions' , ['title' => "Recent Transcations", 'transactions' => $transactions]) --}}

                <div class="dash">
                <h1 class="dash__tabs--headings">Overview</h1>
                    <div class="row charts">
                        <div class="col-lg-4">
                            <h2 class="charts--title"><i class="fad fa-chart-pie"></i> Customers Rating</h2>
                            <canvas id="myChart2" width="1000" height="700"></canvas>
                        </div>
                        <div class="col-lg-4">
                            <h2 class="charts--title"><i class="fad fa-chart-bar"></i> Product Reviews</h2>
                            <canvas id="myChart3" width="1000" height="700"></canvas>
                        </div>
                        <div class="col-lg-4">
                            <h2 class="charts--title"><i class="fad fa-chart-pie"></i> ChefRunTown ratings</h2>
                            <canvas id="myChart4" width="1000" height="700"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
