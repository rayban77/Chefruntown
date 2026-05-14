<div class="modal fade" tabindex="-1" id="edit_dish_image_modal_{{ $image->id }}" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Edit Dish Image</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('chef.image.update' , $image->id)}}" method="post" id="" enctype="multipart/form-data"> @csrf @method('put')
                    <input type="hidden" value="{{ $dish->id }}" name="food_id" required>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="dash__tabs--labels">Set as Default</label>
                            <select id="selected" name="selected" class="dash__tabs--inputs" required>
                                <option value="" disabled selected>Select default image</option>
                                <option value="1" {{ $image->selected == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ $image->selected == 0 ? 'selected' : '' }}>No</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary dash__tabs--btn" data-ripple>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
