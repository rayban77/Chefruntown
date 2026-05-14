<style>
    .search_btn{
        position: absolute;
        top: 0px;
        right: 10px;
        background-color: grey;
        padding: 5px;
    }
</style>
<div class="modal fade" tabindex="-1" id="add_dish_image_modal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Add Dish Image</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('chef.image.store')}}" method="post" id="add_food_form" enctype="multipart/form-data"> @csrf
                    <input type="hidden" value="{{ $dish->id }}" name="food_id" required>
                    <div class="row">
                       <div class="col-md-12">
                            {{-- <label class="dash__tabs--labels" for="image">Image <small class="color_red">Recommended size: 640px X 360px</small></label> --}}
                            <input type="text" name="image" class="dash__tabs--inputs" id="filterImagesInput" placeholder="Search for image" required>
                            <span class="search_btn">
                                <button class="btn btn-dark" type="button" id="filterImagesBtn" action="{{ route('api.chef.filterImages') }}">Search</button>
                            </span>
                        </div>
                        {{-- <div class="col-md-4 mt-4">
                            <button type="submit" class="btn btn-info dash__tabs--btn" data-ripple>Filter</button>
                        </div> --}}
                        <div class="col-md-12">
                            <label class="dash__tabs--labels">Default</label>
                            <select id="selected" name="selected" class="dash__tabs--inputs" required>
                                <option value="" disabled selected>Select default image</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary dash__tabs--btn" data-ripple>Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
