@extends('web.layouts.app' , ['title' => 'Home'])
@section('content')
<!--banner start-->
<section class="block-preview">
    <div class="cover-banner"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-6 col-sm-12">
                <div class="left-text-b">
                    <h1 class="title">Choose, Order and Checkout</h1>
                    <h6 class="exeption">Specify your address to suggest you the fast delivery</h6>
                    <p>Get our services from 24 hours.</p>
                    <a class="bnr-btn btn-link" href="{{ route('dish.index') }}">Go To Dishes</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                <form action="{{ route('dish.index') }}" method="GET">
                    <div class="form-box">
                        <div class="input-group-prepend">
                            <div class="input-group-text"><i class="fas fa-map-marker-alt"></i></div>
                        </div>
                        <select class="find-address skills" name="region" type="text" placeholder="Choose your location" >
                            <option value="" disabled selected> Select Region</option>
                            @foreach ($regions as $region)
                                <option value="{{$region->id}}" data-url="{{ route('region_food_categories' , $region->id) }}">{{$region->name}}</option>
                            @endforeach
                        </select>
                        <div class="input-group-prepend">
                            <div class="input-group-text-1"><i class="fas fa-utensils"></i></div>
                        </div>
                        <input class="find-resto skills" name="searchKeyword" type="text" placeholder="Food name or type" />
                        <button class="search-btn btn-link" type="submit">Find Food</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!--banner end-->

<!--browse-places start-->
<section class="browse-places">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="browse-heading">
                    <h6> Browse Places </h6>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="owl-carousel browse-owl owl-theme">
                    <div class="item">
                        <div class="places">
                            <a href="places_nearby.html">
                                <div class="b-icon">
                                    <img src="{{ $web_source }}/images/homepage/browse_places/01.svg" alt="">
                                </div>
                                <div class="b-text">
                                    Near by
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="item">
                        <div class="places">
                            <a href="places_cafes.html">
                                <div class="b-icon">
                                    <img src="{{ $web_source }}/images/homepage/browse_places/02.svg" alt="">
                                </div>
                                <div class="b-text">
                                    Cafes & More
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="item">
                        <div class="places">
                            <a href="places_cafes.html">
                                <div class="b-icon">
                                    <img src="{{ $web_source }}/images/homepage/browse_places/03.svg" alt="">
                                </div>
                                <div class="b-text">
                                    Drinks & Nightkise
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="item">
                        <div class="places">
                            <a href="places_cafes.html">
                                <div class="b-icon">
                                    <img src="{{ $web_source }}/images/homepage/browse_places/04.svg" alt="">
                                </div>
                                <div class="b-text">
                                    Desserts & Bakes
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="item">
                        <div class="places">
                            <a href="upcoming_events.html">
                                <div class="b-icon">
                                    <img src="{{ $web_source }}/images/homepage/browse_places/05.svg" alt="">
                                </div>
                                <div class="b-text">
                                    Upcoming Events
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="item">
                        <div class="places">
                            <a href="places_cafes.html">
                                <div class="b-icon">
                                    <img src="{{ $web_source }}/images/homepage/browse_places/06.svg" alt="">
                                </div>
                                <div class="b-text">
                                    Newly Opened
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--browse-places end-->
<!--how-to-work start-->
<section class="how-to-work">
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-sm-12 col-xs-12">
                <div class="work-item">
                    <div class="work-img">
                        <img src="{{ $web_source }}/images/homepage/how-to-work/img_1.svg" alt="">
                    </div>
                    <div class="work-text">
                        <h4>Become A Chef</h4>
                        <p>Display your cooking skills by registering with us.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12">
                <div class="work-item">
                    <div class="work-img">
                        <img src="{{ $web_source }}/images/homepage/how-to-work/img_3.svg" alt="">
                    </div>
                    <div class="work-text">
                        <h4>Become A Runner</h4>
                        <p>Join as a Runner. Work anytime, anywhere, at your own convenience. Deliver with ease. </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12">
                <div class="work-item">
                    <div class="work-img">
                        <img src="{{ $web_source }}/images/homepage/how-to-work/img_2.svg" alt="">
                    </div>
                    <div class="work-text">
                        <h4>Try the App</h4>
                        <p>Get 10% off your first order. Interact with thousands of Foodies near you. Get the latest food updates.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--how-to-work end-->
<!--discover-new-restaurants-&-book-now start-->
<!-- <section class="new-restaurants-book-now">
    <div class="container">
        <Div class="row">
            <div class="col-md-12">
                <div class="new-heading">
                    <h1> Discover New Chefs & Book Now </h1>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="new-resto">
                    <div class="large-12 columns">
                        <div class="owl-carousel dis-owl owl-theme">
                            <div class="item">
                                <a href="#"><img src="{{ $web_source }}/images/homepage/resto-book/img_1.jpg" alt=""></a>
                            </div>
                            <div class="item">
                                <a href="#"><img src="{{ $web_source }}/images/homepage/resto-book/img_2.jpg" alt=""></a>
                            </div>
                            <div class="item">
                                <a href="#"><img src="{{ $web_source }}/images/homepage/resto-book/img_3.jpg" alt=""></a>
                            </div>
                            <div class="item">
                                <a href="#"><img src="{{ $web_source }}/images/homepage/resto-book/img_4.jpg" alt=""></a>
                            </div>
                            <div class="item">
                                <a href="#"><img src="{{ $web_source }}/images/homepage/resto-book/img_5.jpg" alt=""></a>
                            </div>
                            <div class="item">
                                <a href="#"><img src="{{ $web_source }}/images/homepage/resto-book/img_1.jpg" alt=""></a>
                            </div>
                            <div class="item">
                                <a href="#"><img src="{{ $web_source }}/images/homepage/resto-book/img_2.jpg" alt=""></a>
                            </div>
                            <div class="item">
                                <a href="#"><img src="{{ $web_source }}/images/homepage/resto-book/img_3.jpg" alt=""></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!--discover-new-restaurants-&-book-now end-->
<!--order-food-online-in-your-area start-->
<section class="order-food-online">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="new-heading">
                    <h1> Choose your favorite meal </h1>
                </div>
                {{-- <div class="your-location">
                    Currrent Location: <span><i class="fas fa-map-marker-alt"></i>{{ $my_location["displayName"] }}</span>
                </div> --}}
                <div class="all-items">
                    <div class="search col-lg-4 col-md-6 col-sm-12 col-xs-12">
                        <form action="{{ route('dish.index') }}" method="GET">
                            <input class="search-location" name="filter_location" type="search" placeholder="Enter Your Location" value="{{ $my_location["displayName"] }}"/>
                            <div class="icon-btn">
                                <div class="cross-icon">
                                    <i class="fas fa-crosshairs"></i>
                                </div>
                                <div class="s-m-btn">
                                    <button class="search-meal-btn btn-link">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($dishes as $dish)
                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
                    @include('web.fragments.dish_item' , ['dish' => $dish])
                </div>
            @endforeach
        </div>
        <div class="meal-btn">
            <a href="{{ route("dish.index") }}" class="m-btn btn-link">Show All</a>
        </div>
    </div>
</section>
<!--order-food-online-in-your-area end-->
<!--offer-banners start-->
<section class="offer-banners">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="banner">
                    <div class="ads-banner"></div>
                    <div class="banner-items banner-items-1">
                        <div class="bnnr-text">
                            <h2>Get your daily deals</h2>
                            <p>Use code to get 5%  on your first order.</p>
                        </div>
                        <div class="offer-button mt-4">
                            <a href="#" class="of-btn btn-link">Order Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="banner">
                    <div class="ads-banner" style="background-image: url({{ $web_source }}/images/homepage/offer-banners/banner-2.jpg)"></div>
                    <div class="banner-items banner-items-2">
                        <div class="bnnr-text">
                            <h2>Membership<span><i class="fas fa-long-arrow-alt-right"></i></span>Open Now</h2>
                            <p>Memberships are now open for<br> purchases.</p>
                        </div>
                        <div class="offer-button">
                            <a href="#" class="of-btn btn-link">Sign up Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--offer-banners end-->
<!--quick-searches start-->
<section class="quick-searches">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="new-heading">
                    <h1> Quick Searches </h1>
                </div>
                <div class="sub-title">
                    Discover Restauranrs By Type of Meal
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-8">
                <div class="all-meals">
                    <div class="row justify-content-center">
                        <div class="col-lg-10 col-md-8">
                            <div class="owl-carousel searchs-owl owl-theme">
                                <div class="item">
                                    <a href="#">
                                        <div class="meal-icon">
                                            <img src="{{ $web_source }}/images/homepage/quick-searches/meal-1.svg" alt="">
                                        </div>
                                        <div class="meal-title">
                                            Breakfast
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="#">
                                        <div class="meal-icon">
                                            <img src="{{ $web_source }}/images/homepage/quick-searches/meal-2.svg" alt="">
                                        </div>
                                        <div class="meal-title">
                                            Lunch
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="#">
                                        <div class="meal-icon">
                                            <img src="{{ $web_source }}/images/homepage/quick-searches/meal-3.svg" alt="">
                                        </div>
                                        <div class="meal-title">
                                            Dinner
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="#">
                                        <div class="meal-icon">
                                            <img src="{{ $web_source }}/images/homepage/quick-searches/meal-4.svg" alt="">
                                        </div>
                                        <div class="meal-title">
                                            Cafe's
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <a href="#">
                                        <div class="meal-icon">
                                            <img src="{{ $web_source }}/images/homepage/quick-searches/meal-5.svg" alt="">
                                        </div>
                                        <div class="meal-title">
                                            Delivery
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--quick-searches end-->

<!--featured-restaurants start-->
<section class="featured-restaurants">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="new-heading">
                    <h1> Featured Chefs </h1>
                </div>
                <div class="bg-resto">
                    <div class="resto-item">
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-img">
                                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn%3AANd9GcTcBJG1YHV8E5E9ZEBQf7iYaxgOoqj5cgEfRA&usqp=CAU" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Food Roster </a></h4>
                                        <p>Indian Chef</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-location">
                                    <span><i class="fas fa-map-marker-alt"></i></span>New York City,1569
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#"> View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="resto-item">
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-img">
                                    <img src="https://img.wonderhowto.com/img/53/62/63527023609846/0/these-chef-secrets-will-turn-your-home-cooked-meals-into-5-star-restaurant-tastes.1280x600.jpg" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Chef House </a></h4>
                                        <p>American Chef</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-location">
                                    <span><i class="fas fa-map-marker-alt"></i></span>New York City,1569
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#"> View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="resto-item">
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-img">
                                    <img src="https://imagesvc.meredithcorp.io/v3/mm/image?url=https%3A%2F%2Fcdn-image.realsimple.com%2Fsites%2Fdefault%2Ffiles%2Fcheesy-roasted-sweet-potatoes_0_0.jpg" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Rooster </a></h4>
                                        <p>Indian Chef</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-location">
                                    <span><i class="fas fa-map-marker-alt"></i></span>New York City,1569
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#"> View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="resto-item">
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-img">
                                    <img src="https://i.pinimg.com/originals/1e/06/cf/1e06cfe04ae2a69abfc93ec6dffb7722.jpg" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Limon Resto </a></h4>
                                        <p>Australian Chef</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-location">
                                    <span><i class="fas fa-map-marker-alt"></i></span>New York City,1569
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#"> View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="resto-item">
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-img">
                                    <img src="https://www.wallpaperflare.com/static/636/109/276/cake-cherry-chocolate-sweet-wallpaper.jpg" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Ramen Bakery </a></h4>
                                        <p>Canadian Bakery</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="resto-location">
                                    <span><i class="fas fa-map-marker-alt"></i></span>New York City,1569
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#"> View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="new-heading treading-sellers">
                    <h1> Treading This Week Sellers</h1>
                </div>
                <div class="bg-resto">
                    <div class="treading-item">
                        <div class="row">
                            <div class=" col-lg-7 col-md-6">
                                <div class="resto-img">
                                    <img src="https://i.pinimg.com/originals/43/b0/a2/43b0a28275219a566afec98e053cc8e3.jpg" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Steak Resto </a></h4>
                                        <p>Treading</p>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-5 col-md-6 ">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#">View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="treading-item">
                        <div class="row">
                            <div class="col-lg-7 col-md-6">
                                <div class="resto-img">
                                    <img src="https://www.colinket.com/wp-content/uploads/2019/06/38640711b8ec331c21104624_original_.jpg" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Meshi </a></h4>
                                        <p>Treading</p>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-5 col-md-6">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#"> View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="treading-item">
                        <div class="row">
                            <div class="col-lg-7 col-md-6">
                                <div class="resto-img">
                                    <img src="https://www.bigbasket.com/media/uploads/recipe/w-l/1042_1.jpg" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Momo Resto </a></h4>
                                        <p>Treading</p>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-5 col-md-6">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#"> View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="treading-item">
                        <div class="row">
                            <div class="col-lg-7 col-md-6">
                                <div class="resto-img">
                                    <img src="https://www.ruchikrandhap.com/wp-content/uploads/2015/02/BasicFishFry4-1.jpg" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Rooster </a></h4>
                                        <p>Treading</p>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-5 col-md-6">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#"> View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="treading-item">
                        <div class="row">
                            <div class="col-lg-7 col-md-6">
                                <div class="resto-img">
                                    <img src="https://media3.s-nbcnews.com/i/newscms/2016_17/1068096/almost-instant-strawberry-ice-cream-today-20160428-tease_94b20991920e31d40f9b82044aeaf09d.jpg" alt="">
                                    <div class="resto-name">
                                        <h4><a href="#"> Limon Bakery </a></h4>
                                        <p>Treading</p>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-5 col-md-6">
                                <div class="menu-btn">
                                    <a class="mn-btn btn-link" href="#"> View Menu</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</section>
<!--featured restaurants end-->
<!--explore-your-favorite-recipes start-->
<section class="explore-recipes">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="new-heading">
                    <h1> Explore Your Favorite Recipes </h1>
                </div>
            </div>
        </div>
        <div class="b-recipes">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <a href="#">
                        <div class="recipe-item">
                            <img src="https://i.pinimg.com/originals/1b/ab/cf/1babcf04c0f631b7de5ee6bdd2840c87.jpg" alt="">
                            <div class="overlay">
                                <div class="recipes-title">
                                    <h6>North Indian</h6>
                                    <p>75 Videos</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="#">
                        <div class="recipe-item">
                            <img src="https://i.pinimg.com/originals/22/00/7d/22007d89fdb6b178488a2e1024a90fa6.jpg" alt="">
                            <div class="overlay">
                                <div class="recipes-title">
                                    <h6>Fast Food</h6>
                                    <p>105 Videos</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="#">
                        <div class="recipe-item">
                            <img src="https://ak.picdn.net/shutterstock/videos/1150801/thumb/1.jpg" alt="">
                            <div class="overlay">
                                <div class="recipes-title">
                                    <h6>Italian Food</h6>
                                    <p>35 Videos</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="#">
                        <div class="recipe-item">
                            <img src="https://images.unsplash.com/photo-1503764654157-72d979d9af2f?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&w=1000&q=80" alt="">
                            <div class="overlay">
                                <div class="recipes-title">
                                    <h6>Chinese Food</h6>
                                    <p>60 Videos</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="#">
                        <div class="recipe-item">
                            <img src="https://assets.nst.com.my/images/articles/SATAY_MAK_LONGdwfwadefjdnjdjnffwrgrt_1561009735.jpg" alt="">
                            <div class="overlay">
                                <div class="recipes-title">
                                    <h6>Street Food</h6>
                                    <p>45 Videos</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="#">
                        <div class="recipe-item">
                            <img src="https://eskipaper.com/images/pastries-wallpaper-1.jpg" alt="">
                            <div class="overlay">
                                <div class="recipes-title">
                                    <h6>Bakery</h6>
                                    <p>20 Videos</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
        <div class="meal-btn">
            <a href="#" class="m-btn btn-link">Show All</a>
        </div>
    </div>
</section>
<!--explore-your-favorite-recipes end-->
<!--download-link start-->
<section class="pocket-block-preview">
    <div class="pocket-cover-banner" style="background-image: url({{ $web_source }}/images/homepage/bottom-banner.jpg)"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                <div class="pocket-items">
                    <div class="new-heading">
                        <h1>Chefruntown in Your Pocket</h1>
                    </div>
                    <div class="line">
                        <img src="{{ $web_source }}/images/homepage/line.svg" alt="">
                    </div>
                    <p>We’ll send you a link, open it on your phone to download the app.</p>
                    <form class="search-form">
                        <input type="text" class="send-link" placeholder="Enter your email address">
                        <button type="submit" class="pocket-btn">Send Link</button>
                    </form>
                    <div class="download-btns">
                        <a href="#"><img src="{{ $web_source }}/images/homepage/app-store.png" alt=""></a>
                        <a href="#"><img src="{{ $web_source }}/images/homepage/play-store.png" alt=""></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-5">
                <div class="mobile-image">
                    <img src="{{ $web_source }}/images/homepage/mobile.png" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
<!--download-link end-->
@endsection
