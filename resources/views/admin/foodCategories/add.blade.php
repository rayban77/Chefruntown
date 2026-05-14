@extends('admin.layouts.app',[ 'pageTitle' =>  'Add Food Category ' , 'activeGroup'  => 'food_cats', 'activePage' => 'add'])
@section('content')
<div class="container-fluid">
            <div class="block-header">
                <h2>ADD FOOD CATEGORY</h2>
            </div>

            <!-- #END# Vertical Layout -->
            <!-- Vertical Layout | With Floating Label -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                Category Name
                            </h2>
                        </div>
                        <div class="body">

                            @if (Session::has('flash_message_error'))
                                <div class="alert alert-error alert-block">
                                    <button type="button" class="close" data-dismiss="alert">x</button>
                                        <strong>{!! session('flash_message_error') !!}</strong>
                                </div>
                            @endif
                            @if (Session::has('flash_message_success'))
                                <div class="alert alert-success alert-block">
                                    <button type="button" class="close" data-dismiss="alert">x</button>
                                        <strong>{!! session('flash_message_success') !!}</strong>
                                </div>
                            @endif
                            <form action="{{ route('admin.categories.store') }}" method="post" enctype="multipart/form-data"> {{csrf_field()}}
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <select name="region_id" class="form-control" id="region_id" required>
                                            <?php echo $region_dropdown; ?>
                                          </select>
                                        <label class="form-label">Region Name</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" name="name" id="name" required class="form-control">
                                        <label class="form-label">Category Name</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <textarea name="description" id="" class="form-control"></textarea>
                                        <label class="form-label">Category Description</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="file" name="image" id="image" required class="form-control">
                                        <label class="form-label">Category Image</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="number" name="lowest_price" id="lowest_price" required class="form-control">
                                        <label class="form-label">Category lowest price</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="number" name="highest_price" id="highest_price" required class="form-control">
                                        <label class="form-label">Category highest price</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <select name="status" class="form-control" id="">
                                        <option value="{{ $activeStatus }}">Active</option>
                                            <option value="{{ $inactiveStatus }}">Inactive</option>
                                        </select>
                                        <label class="form-label">Category status</label>
                                    </div>
                                </div>

                                <br>
                                <button type="submit" class="btn btn-primary m-t-15 waves-effect">Add</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
@stop
