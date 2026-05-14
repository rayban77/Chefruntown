<div class="modal fade" tabindex="-1" id="add_address_modal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Add Address</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            </div>
            <div class="modal-body">
                <form action="{{  route('user.addresses.store') }}" method="post">
                @csrf
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="">Name</label>
                            <input type="text" class="video-form" id="" name="name" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="">Apartment Number</label>
                            <input type="text" class="video-form" id="" name="apartment_no" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-md-8">
                            <label for="">Address</label>
                            <input type="text" class="video-form" id="" name="address" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">Zip Code</label>
                            <input type="text" class="video-form" id="" name="zip_code" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">Town</label>
                            <input type="text" class="video-form" id="" name="town" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">City</label>
                            <input type="text" class="video-form" id="" name="city" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">State</label>
                            <input type="text" class="video-form" id="" name="state" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">Country</label>
                            <input type="text" class="video-form" id="" name="country" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">Phone</label>
                            <input type="text" class="video-form" id="" name="phone" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">Phone 2</label>
                            <input type="text" class="video-form" id="" name="phone_2" placeholder="e.g. Home Address">
                        </div>
                        <div class="form-group col-12 text-center">
                            <button type="submit" class="btn btn-outline-primary btn-lg">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
