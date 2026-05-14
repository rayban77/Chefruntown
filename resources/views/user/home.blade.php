@extends('web.layouts.app' , ['title' => 'User Dashboard'])

@section('content')
    <section class="title-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="left-title-text">
                    <h3>My Account</h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="right-title-text">
                        <ul>
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">My Account</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--title-bar end-->
    <!--my-account start-->
    <section class="my-account">
        <div class="profile-bg">
        <div class="profile-bg--user" style="background-image: url({{ asset($user->avatar) }})"></div>
            <div class="my-Profile-dt">
                <div class="container">
                    <div class="row">
                        <div class="container">
                            <div class="profile-dpt">
                                @if (!empty($user->avatar))
                                    <img height="200px" width="190px" src="{{ asset($user->avatar) }}" alt="" />
                                    @else
                                    <img height="200px" width="190px" src="{{ $web_source }}/images/profile/dp-1.jpg" alt="">
                                @endif
                            </div>
                            <div class="profile-all-dt">
                                <div class="profile-name-dt">
                                    <h1>{{ Auth::user()->fname }} {{ Auth::user()->lname }}</h1>
                                    <p><span><i class="fas fa-user-alt"></i></span>{{ Auth::user()->role }}</p>
                                </div>
                                <div class="profile-dt">
                                    <ul>
                                        <li>
                                            <a href="{{ route('user.settings') }}" class="setting-btn btn-link"><span><i class="fas fa-cog"></i></span>Setting</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--my-account end-->
    <!--my-account-tabs start-->
    <section class="all-profile-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-4 col-12">
                    <div class="left-tab-links">
                        <div class="nav nav-pills nav-stacked nav-tabs ui vertical menu fluid">
                            <a href="#about" data-toggle="tab" class="item user-tab cursor-pointer">About</a>
                            {{-- <a href="#reviews" data-toggle="tab" class="item user-tab cursor-pointer">Reviews</a>
                            <a href="#ratings" data-toggle="tab" class="item user-tab cursor-pointer">Rating</a> --}}
                            <a href="#manage-wallets" data-toggle="tab" class="item user-tab cursor-pointer">My Wallet</a>
                            <a href="#my-addresses" data-toggle="tab" class="item user-tab cursor-pointer">My Addresses</a>
                            <a href="#my-orders" data-toggle="tab" class="item user-tab cursor-pointer">My Orders</a>
                            <a href="#order-history" data-toggle="tab" class="item user-tab cursor-pointer">Order History</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="tab-content">


                        @include("user.fragments.tabs.about")

                        {{-- <div class="tab-pane" id="reviews">
                            <div class="timeline">
                                <div class="tab-content-heading">
                                    <h4>Reviews</h4>
                                </div>
                                <div class="main-comments">
                                    <div class="rating-1">
                                        <div class="user-detail-heading">
                                            <a href="user_profile_view.html"><img src="images/recipe-details/comment-5.png" alt=""></a>
                                            <h4> Joy Cutler</h4><br>
                                            <div class="rate-star">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <span>4.5</span>
                                            </div>
                                        </div>
                                        <div class="reply-time">
                                            <p><i class="far fa-clock"></i>12 hours ago</p>
                                        </div>
                                        <div class="comment-description">
                                            <p>Morbi hendrerit ipsum vel feugiat maximus. Duis posuere justo neque, sit amet efficitur quam aliquam non. Integer gravida ex quis lacinia consectetur.</p>
                                        </div>

                                    </div>

                                    <div class="like-comment-dt">
                                        <ul>
                                            <li>
                                                <span class="views" data-toggle="tooltip" data-placement="top" title="Likes">
                                                    <i class="fas fa-heart"></i>
                                                    <ins>Like 562</ins>
                                                </span>
                                            </li>
                                            <li>
                                                <span class="views" data-toggle="tooltip" data-placement="top" title="Comments">
                                                    <i class="fas fa-comment-alt"></i>
                                                    <ins>Comments 01</ins>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="reply-review-1">
                                        <div class="user-detail-heading">
                                            <a href="user_profile_view.html"><img src="images/recipe-details/reply-1.png" alt=""></a>
                                            <h4> Rock Smith</h4>
                                        </div>
                                        <div class="reply-time">
                                            <p><i class="far fa-clock"></i>12 hours ago</p>
                                        </div>
                                        <div class="comment-description">
                                            <p> Thank you</p>
                                        </div>
                                        <div class="like-report">
                                            <ul>
                                                <li>
                                                    <span class="views" data-toggle="tooltip" data-placement="top" title="Likes">
                                                        <i class="fas fa-heart"></i>
                                                        <ins>Like 1</ins>
                                                    </span>
                                                </li>
                                                <li>
                                                    <span class="views" data-toggle="tooltip" data-placement="top" title="Comments">
                                                        <ins>Report</ins>
                                                    </span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="reply-comment">
                                        <div class="post-items">
                                            <div class="reply-dp">
                                                <a href="my_dashboard.html"><img src="images/recipe-details/reply-1.png" alt=""></a>
                                            </div>
                                            <form>
                                                <input type="text" class="comment-input-1" name="post" placeholder="Write a comment - @tag friends">
                                                <input class="reply-btn btn-link" type="submit" value="Post">
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="ratings">
                            <div class="timeline">
                                <div class="tab-content-heading">
                                    <h4>Ratings</h4>
                                </div>
                                <div class="main-comments">
                                    <div class="rating-1">
                                        <div class="user-detail-heading">
                                            <a href="user_profile_view.html"><img src="images/recipe-details/comment-5.png" alt=""></a>
                                            <h4> Joy Cutler</h4><br>
                                            <div class="rate-star">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <span>4.5</span>
                                            </div>
                                        </div>
                                        <div class="reply-time">
                                            <p><i class="far fa-clock"></i>12 hours ago</p>
                                        </div>
                                        <div class="comment-description">
                                            <p>Morbi hendrerit ipsum vel feugiat maximus. Duis posuere justo neque, sit amet efficitur quam aliquam non. Integer gravida ex quis lacinia consectetur.</p>
                                        </div>

                                    </div>
                                    <div class="review-tags">
                                            <p><ins>Tags :</ins><a href="#">Johnson,</a> <a href="#"> Jasica,</a><a href="#"> Joy William,</a> <a href="#"> Johnson,</a><a href="#"> Jass Singh,</a>&nbsp; <span> and</span>&nbsp; <a href="#">8 others</a></p>
                                    </div>
                                    <div class="post-images">
                                        <div class="select-images">
                                            <ul>
                                                <li class="image-select">
                                                    <img src="images/restaurant-detail/add-1.jpg" alt="">
                                                </li>
                                                <li class="image-select">
                                                    <img src="images/restaurant-detail/add-2.jpg" alt="">
                                                </li>
                                                <li class="image-select">
                                                    <img src="images/restaurant-detail/add-3.jpg" alt="">
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="like-comment-dt">
                                        <ul>
                                            <li>
                                                <span class="views" data-toggle="tooltip" data-placement="top" title="Likes">
                                                    <i class="fas fa-heart"></i>
                                                    <ins>Like 562</ins>
                                                </span>
                                            </li>
                                            <li>
                                                <span class="views" data-toggle="tooltip" data-placement="top" title="Comments">
                                                    <i class="fas fa-comment-alt"></i>
                                                    <ins>Comments 01</ins>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="reply-review-1">
                                        <div class="user-detail-heading">
                                            <a href="user_profile_view.html"><img src="images/recipe-details/reply-1.png" alt=""></a>
                                            <h4> Rock Smith</h4>
                                        </div>
                                        <div class="reply-time">
                                            <p><i class="far fa-clock"></i>12 hours ago</p>
                                        </div>
                                        <div class="comment-description">
                                            <p> Thank you</p>
                                        </div>
                                        <div class="like-report">
                                            <ul>
                                                <li>
                                                    <span class="views" data-toggle="tooltip" data-placement="top" title="Likes">
                                                        <i class="fas fa-heart"></i>
                                                        <ins>Like 1</ins>
                                                    </span>
                                                </li>
                                                <li>
                                                    <span class="views" data-toggle="tooltip" data-placement="top" title="Comments">
                                                        <ins>Report</ins>
                                                    </span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="reply-comment">
                                        <div class="post-items">
                                            <div class="reply-dp">
                                                <a href="my_dashboard.html"><img src="images/recipe-details/reply-1.png" alt=""></a>
                                            </div>
                                            <form>
                                                <input type="text" class="comment-input-1" name="post" placeholder="Write a comment - @tag friends">
                                                <input class="reply-btn btn-link" type="submit" value="Post">
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <div class="tab-pane" id="my-addresses">
                            <div class="timeline">
                                <div class="tab-content-heading">
                                    <h4>
                                        My Addresses
                                        <span class="">
                                            <a href="" data-toggle="modal" data-target="#add_address_modal"  class="fl-r">New Address</a>
                                        </span>
                                    </h4>
                                </div>
                                <div class="my-orders">
                                    <div class="row">
                                        @forelse ($my_addresses as $address)
                                            <div class="col-12">
                                                @include('web.fragments.my_address_card_item' , ['classes' => 'pl-2 pr-2 mb-2' , 'address' => $address])
                                            </div>
                                            @empty
                                            <h2>No Address found </h2>
                                        @endforelse
                                        @include('web.fragments.modals.add_address')
                                    </div>
                                </div>
                            </div>
                        </div>

                       @include("user.fragments.tabs.ordered_dishes" , ["ordered_dishes" => $ordered_dishes])

                       @include("user.fragments.tabs.order_history", ["order_history" => $order_history])


                        <div class="tab-pane" id="manage-cards">
                            <div class="timeline">
                                <div class="tab-content-heading">
                                    <h4>Payments</h4>
                                </div>
                                <div class="payments">
                                    <div class="payment-dt">
                                        <h4>Manage Cards</h4>
                                        <p>No Cards Manage</p>
                                    </div>
                                    <div class="card-dbt">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-12">
                                                    <h4>Add New card*</h4>
                                                    <form>
                                                        <div class="form-group">
                                                            <input type="text" class="video-form" id="cardNumber" name="cardNumber" placeholder="Card Number">
                                                        </div>
                                                        <div class="form-group">
                                                            <input type="text" class="video-form" id="cardHolder" name="cardHolder" placeholder="Holder Name">
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-4 col-12 pm-right">
                                                                <div class="form-group">
                                                                    <select class="selectpicker" tabindex="-98">
                                                                        <option value="0">Month</option>
                                                                        <option value="1">January</option>
                                                                        <option value="2">February</option>
                                                                        <option value="3">March</option>
                                                                        <option value="4">April</option>
                                                                        <option value="5">May</option>
                                                                        <option value="6">June</option>
                                                                        <option value="7">July</option>
                                                                        <option value="8">August</option>
                                                                        <option value="9">September</option>
                                                                        <option value="10">October</option>
                                                                        <option value="11">November</option>
                                                                        <option value="12">December</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 col-12 pm-left pm-right">
                                                                <div class="form-group">
                                                                    <select class="selectpicker" tabindex="-98">
                                                                        <option value="0">Year</option>
                                                                        <option value="1">2019</option>
                                                                        <option value="2">2020</option>
                                                                        <option value="3">2021</option>
                                                                        <option value="4">2022</option>
                                                                        <option value="5">2023</option>
                                                                        <option value="6">2024</option>
                                                                        <option value="7">2025</option>
                                                                        <option value="8">2026</option>
                                                                        <option value="9">2027</option>
                                                                        <option value="10">2028</option>
                                                                        <option value="11">2029</option>
                                                                        <option value="12">2030</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 col-12 pm-left">
                                                                <div class="form-group">
                                                                    <input type="text" class="video-form" id="cardCvv" placeholder="Cvv">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-12 ">
                                                                <div class="form-group">
                                                                    <button class="card-btn btn-link">Add Card</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                       @include("user.fragments.tabs.wallet")

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
