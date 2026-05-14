<div class="card pb-4">
    @if($image->selected == 1)
    <div class="dash__tabs-dish--counter">
        <span></span>
    </div>
    @endif
    <div class="dash__tabs--food-img dash__tabs--food-img-1" style="background-image: url({{ $image->image }})"></div>
    <div class="dash__tabs--food-content">
        <div class="dash__orders--btnbox">
            <a data-ripple href="" data-toggle="modal" data-target="#edit_dish_image_modal_{{ $image->id }}"
                class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-acc acceptBtn"><i
                    class="fal fa-edit"></i> Edit</a>
            <a data-ripple href="" data-toggle="modal" data-target="#view_dish_image_modal_{{ $image->id }}" class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-view"><i
                    class="fal fa-eye"></i> View</a>
            <form action="{{ route('chef.image.destroy' , $image->id)}}" method="post" onsubmit="return confirm('Are you sure you want to delete this image?')">@csrf @method('delete')
                <button data-ripple class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-dec"><i
                    class="fal fa-trash"></i> Delete</button>
            </form>
        </div>
    </div>
    @include('chef.fragments.modals.edit_dish_image_modal' , ['dish' => $dish , 'image' => $image])
    @include('chef.fragments.modals.view_dish_image_modal' , ['image' => $image])
</div>
