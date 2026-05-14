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
                    <input type="hidden" value="" name="images" class="imagesInput" required>
                    <div class="row">
                       <div class="col-md-12">
                            <input type="text" class="dash__tabs--inputs" id="filterImagesInput" placeholder="Search for image" >
                            <span class="search_btn">
                                <button class="btn btn-dark" type="button" id="filterImagesBtn" action="{{ route('api.chef.filterImages') }}">Search</button>
                            </span>
                        </div>
                    </div>
                    <div class="hasDishImages">
                        <div class="row ml-1 mr-1" id="filterImagesList">
                            <div class="col-12 text-center">
                                Search for images
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary dash__tabs--btn hasDishImages d-none" data-ripple>Save</button>
                        </div>
                    </div>
                    <div class="noDishImages mb-4 text-center d-none">
                        No Images
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
