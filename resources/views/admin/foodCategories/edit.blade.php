@extends('admin.layouts.app',[ 'pageTitle' =>  'Add Category | Admin' , 'activeGroup'  => 'add_Category', 'activePage' => 'add_Category'])
@section('content')
<div class="container-fluid">
            <div class="block-header">
                <h2>UPDATE CATEGORY</h2>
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
                            <form enctype="multipart/form-data" method="post" action="{{ route('admin.categories.update' , $categoryDetails->id) }}">{{csrf_field()}} @method('put')
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" name="name" id="name" class="form-control" value="{{ $categoryDetails->name }}" required>
                                        <label class="form-label">Category Name</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="file" name="image" id="image" class="form-control" value="{{ $categoryDetails->image }}" required>@if (!empty($categoryDetails->image))
                                        <img style="width:40px;" src="{{ asset('public/FoodCategory_images/'.$categoryDetails->image) }}">
                                      @endif

                                        <label class="form-label">Category Image</label>
                                    </div>
                                </div>

                                <br>
                                <button type="submit" class="btn btn-primary m-t-15 waves-effect">Update</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
@stop
