<div class="col-lg-4 mb-4">
    <div class="dash__tabs-dish--counter">
        <span>{{ $dish->images_count ?? '0' }}</span>
    </div>
    <div class="dash__tabs--food-img dash__tabs--food-img-1" style="background-image: url({{ $dish->default_image }})"></div>
    <div class="dash__tabs--food-content">
        <h2 class="dash__tabs--food-heading"> {{ $dish->name ?? '' }} </h2>
        <h4 class="dash__tabs--food-user">Total Orders: <span>{{ $dish->orders_count ?? '' }}</span></h4>
        <h4 class="dash__tabs--food-delivery">Est. delivery time: <span>{{ $dish->delivery_time_f ?? '' }}</span></h4>

        <p class="dash__tabs--food-des dash__tabs--food-des-1">
            <span>Description:</span>
            {{ $dish->description ?? '' }}
        </p>
        <div class="dash__orders--btnbox">
            <a data-ripple href="{{ route('chef.dishes.edit' , $dish->id) }}"
                class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-acc acceptBtn"><i
                    class="fal fa-edit"></i> Edit</a>
            <a data-ripple href="{{ route('chef.dishes.show' , $dish->id) }}" class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-view"><i
                    class="fal fa-eye"></i> View</a>
            <form action="{{ route('chef.dishes.destroy', $dish->id)}}" method="post" onsubmit=" return confirm('Are you sure you want to delete this dish and its images?')">@csrf @method('delete')
                <button data-ripple class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-dec"><i
                    class="fal fa-trash"></i> Delete</button>
            </form>
        </div>
    </div>
</div>
