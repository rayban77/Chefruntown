@if (!empty($chef))
<div class="partner-section">
    <div class="partner-bar">
        <div class="partner-topbar">
            <div class="partner-dt">
                <a href="{{ $chef->getResturantRoute() }}">
                    <img src="{{ $chef->getDisplayImage() }}" class="img-responsive" title="{{ $chef->getDisplayName() }}`s display photo" alt="" />
                </a>
                <div class="partner-name">
                    <a href="{{ $chef->getResturantRoute() }}"><h4>{{ $chef->getDisplayName() }}</h4></a>
                    <div class="country">{{ optional($chef->state)->name }}, {{ optional($chef->country)->name }}</div>
                    <p><span><i class="fas fa-map-marker-alt"></i></span>{{ $chef->kitchen_address }}</p>
                    <div class="bagde-dt">
                        <div class="partner-badge">
                            Verified
                        </div>
                        {{-- <p>Casual Dining</p> --}}
                    </div>
                </div>
                <div class="online-offline">
                    <p><span class="span-1 active"><i class="fas fa-circle"></i></span>Online</p>
                </div>
            </div>
        </div>
        <div class="partner-subbar">
            <div class="detail-text">
                <ul>
                    <li>Open - Close : {{ $chef->getAvailableTimes() }} </li>
                    <li>Cuisines : {{ $chef->getCuisines() }}</li>
                    {{-- <li>Featured : Treading</li> --}}
                    {{-- <li>Discount : 20% of on all orders</li> --}}
                    <li>Reviews : <div class="review-stars">
                        @for ($i = 0; $i < 5; $i++)
                            @if ($i < $chef->rating_stars)
                                <i class="fas fa-star"></i>
                            @else
                                <i class="fas fa-star" style="color: grey"></i>
                            @endif
                        @endfor						
                        <span>{{ number_format($chef->rating_stars, 1) }}</span> 								
                        </div>
                    </li>
                </ul>
            </div>
            <div class="bookmark">
                <span><i class="far fa-bookmark"></i>Bookmark</span>
            </div>
        </div>
        <div class="partner-bottombar">
            <ul class="bottom-partner-links">
                {{-- <li><a href="#" data-toggle="tooltip" data-placement="top" title="Call Now"><i class="fas fa-phone"></i>Call Now</a></li> --}}
                {{-- <li class="line-lr"><a href="#" data-toggle="tooltip" data-placement="top" title="Order Now"><i class="fas fa-shopping-cart"></i>Order Now</a></li> --}}
                <li><a href="{{ $chef->getResturantRoute() }}" data-toggle="tooltip" data-placement="top" title="View Menu"><i class="fas fa-book"></i>View Menu</a></li>
            </ul>
        </div>
    </div>
</div>

@endif
