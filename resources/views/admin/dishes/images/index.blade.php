@extends('admin.layouts.app',[ 'pageTitle' =>  'Dish Verification Center | Dishes' , 'activeGroup'  => 'verification_dish_center', 'activePage' => 'verify_dishes'])
@section('content')
     <div class="container-fluid">

            <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                DISH IMAGE GALLERY
                                <span class="fr">
                                    <a href="" data-toggle="modal" data-target="#add" class="btn btn-primary btn-sm">Add Image</a>
                                </span>
                            </h2>
                        </div>
                        <div class="body">
                            <div class="row">
                                @foreach($images as $image)
                                    <div class="col-md-3">
                                        <a href="{{ $image->getImage() }}" title="Click to view image in full">
                                            <div class="image_holder" style="background-image: url({{ $image->getImage() }})"></div>
                                        </a>
                                        <div class="top_overlay">
                                            <a href="" data-toggle="modal" data-target="#edit_{{ $image->id }}" class="btn btn-outline-primary sm mt-2">Edit</a>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 text-center mt-3">
                                                {{optional($image->category)->name}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" tabindex="-1" id="edit_{{ $image->id }}" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-md">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4>Edit Dish Image</h4>
                                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{  route('admin.image.gallery.update' , $image->id) }}" method="post"  enctype="multipart/form-data">
                                                    @csrf
                                                    @method('put')
                                                        <div class="form-row">
                                                            <div class="form-group col-md-6">
                                                                <label for="">Name</label>
                                                                <input type="text" class="form-control" value="{{ $image->name }}" id="" name="name" placeholder="e.g. Rice">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label for="">Status</label>
                                                                <select name="status" class="form-control" id="" value="{{ $image->status }}" >
                                                                    <option value="" disabled selected >Select Option</option>
                                                                    <option value="{{ $activeStatus }}" {{ $image->status == $activeStatus ? 'selected' : '' }}> Visible </option>
                                                                    <option value="{{ $inactiveStatus }}" {{ $image->status == $inactiveStatus ? 'selected' : '' }}> Disabled </option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-12 text-center mt-2">
                                                                <button type="submit" class="btn btn-outline-primary btn-lg">Save</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Exportable Table -->
        </div>




        <div class="modal fade" tabindex="-1" id="add" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4>Add Dish Image</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                    </div>
                    <div class="modal-body">
                        <form action="{{  route('admin.image.gallery.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="">Status</label>
                                    <select name="food_image_category_id" class="form-control" id=""  >
                                        <option value="" disabled selected >Select Option</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="">Image Source</label>
                                    <select name="source" class="form-control img_source_selector" target="#add_image_input" required>
                                        <option value="Upload"> Upload </option>
                                        <option value="Url"> Url </option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Image</label>
                                    <input type="file" class="form-control" id="add_image_input" name="image">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="">Status</label>
                                    <select name="status" class="form-control" id="" required>
                                        <option value="" disabled selected >Select Option</option>
                                        <option value="{{ $activeStatus }}"> Visible </option>
                                        <option value="{{ $inactiveStatus }}"> Disabled </option>
                                    </select>
                                </div>
                                <div class="form-group col-12 text-center mt-2">
                                    <button type="submit" class="btn btn-outline-primary btn-lg">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
@stop
@section('script')
<script>
    $('.img_source_selector').on('change' , function(){
        let item = $(this);
        let type = "";
        if(item.val() == 'Upload'){
            type = 'file';
        }
        else{
            type = 'text';
        }
        $(item.attr('target')).val('');
        $(item.attr('target')).attr('type' , type);
    })
</script>
@stop
