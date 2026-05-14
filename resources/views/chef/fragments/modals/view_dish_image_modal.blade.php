<div class="modal fade" tabindex="-1" id="view_dish_image_modal_{{ $image->id }}" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4>View Dish Image</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            </div>
            <div class="modal-body">
                <img src="{{ $image->image }}" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>
