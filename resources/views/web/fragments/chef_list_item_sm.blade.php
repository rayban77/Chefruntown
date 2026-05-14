@if (!empty($chef))
<li>
    <a href="{{ $chef->getResturantRoute() }}">
        <img src="{{ $chef->getDisplayImage() }}" class="img-responsive" alt="image" title="{{ $chef->getDisplayName() }}`s display photo" />
    </a>
    <div class="caption">
        <a href="{{ $chef->getResturantRoute() }}"><h4>{{ $chef->getDisplayName() }}</h4></a>
        <p>{{ optional($chef->state)->name }}, {{ optional($chef->country)->name }}</p>
        <div class="star">
            @for ($i = 0; $i < 5; $i++)
                @if ($i < $chef->rating_stars)
                    <i class="fas fa-star"></i>
                @else
                    <i class="fas fa-star" style="color: grey"></i>
                @endif
            @endfor						
            <span>{{ number_format($chef->rating_stars, 1) }}</span> 								
        </div>
    </div>
</li>
@endif
