@if ($popular_chefs)
    {{-- <div class="show-map-result d-none">
        <a href="#">Show result on map</a>
    </div> --}}
    <div class="popular-restaurants">
        <h4>Popular Chefs </h4>
        <div class="popular-restaurants-items">
            <ul class="list-unstyled">
                @foreach ($popular_chefs as $p_chef)
                    @include("web.fragments.chef_list_item_sm" , ["chef" => $p_chef])
                @endforeach
            </ul>					
        </div>							
    </div>
    {{-- <div class="google-ads">
        <a href="#"><img src="images/partners/google-ad.jpg" alt="image" title="Google Ads"></a>
    </div> --}}
@endif