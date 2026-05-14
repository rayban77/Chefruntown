    <div class="all-meal">
        <div class="top">
            <a href="{{ $dish->getDishDetailsRoute() }}">
                <div class="bg-gradient"></div>
            </a>
            <div class="top-img">
                <img src="{{ $dish->defaultImage() }}" alt="">
            </div>
            <div class="logo-img">
                <img src="{{ $dish->chef->getDisplayImage() }}" alt="">
            </div>
            <div class="top-text">
                <div class="heading">
                    <h4>
                        <a href="{{ $dish->getDishDetailsRoute() }}">{{ $dish->name }}</a>
                    </h4>
                </div>
                <div class="sub-heading">
                    <h5>
                        <a
                            href="{{ $dish->chef->getResturantRoute() }}">{{ str_limit($dish->chef->getDisplayName(), 10) }}</a>
                    </h5>
                    <p>{{ $dish->getFormattedPrice() }}</p>
                </div>
            </div>
        </div>
        <div class="bottom">
            <div class="bottom-text">
                <div class="delivery"><i class="fas fa-shopping-cart"></i>Delivery Fee : Free</div>
                <div class="time"><i class="far fa-clock"></i>Delivery Time :
                    {{ getDeliveryTimes($dish->delivery_time) }}</div>
                @php
                $review = getFoodRatingStats($dish->id);
                @endphp
                <div class="star">
                    @for ($i = 0; $i < 5; $i++)
                        @if ($i < $review['average']) <i class="fas fa-star"></i>
                    @else
                            <i class="fas fa-star" style="color: grey"></i> @endif @endfor
                            <span>{{ $review['average'] }}</span>
                            <div class="comments">
                                @auth
                                    <a href="#" class="cart_icon iconSizeMd" item_id="{{ $dish->id }}">
                                        <i class="fas fa-shopping-cart"></i>
                                    </a>
                                @endauth
                            </div>
                </div>
                <div class="d-none">
                    @include('web.fragments.cart_actions' ,['product' => $dish , 'item_quantity' => 1 , 'useIcons' =>
                    true] )
                </div>
            </div>
        </div>
    </div>
