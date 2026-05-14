@extends('admin.layouts.app',[ 'pageTitle' =>  'Edit Region' , 'activeGroup'  => 'regions', 'activePage' => 'edit'])
@section('content')
<div class="container-fluid">
            <div class="block-header">
                <h2>EDIT REGION</h2>
            </div>

            <!-- #END# Vertical Layout -->
            <!-- Vertical Layout | With Floating Label -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                Region Name
                            </h2>
                        </div>
                        <div class="body">

                            <form action="{{ route('admin.regions.update' , $region->id) }}" method="post" enctype="multipart/form-data"> {{csrf_field()}} @method('put')
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" name="name" id="name" required class="form-control" value="{{ $region->name }}">
                                        <label class="form-label">Region Name</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <label class="form-label">Region Continent</label>
                                        <select name="continent" required class="form-control" id="">
                                            <option value="" disabled selected>Select Continent</option>
                                            @foreach (getAllContinents() as $key => $value)
                                                <option value="{{ $key }}" {{ $region->continent == $key ? 'selected' : '' }}>{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="file" name="image" id="image" class="form-control">
                                        <label class="form-label">Region Image</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <select class="form-control" name="status" id="status">
                                            <option value="{{ $activeStatus }}" {{ $region->status == $activeStatus ? 'selected' : '' }}>Active</option>
                                        <option value="{{ $inactiveStatus }}"  {{ $region->status == $inactiveStatus ? 'selected' : '' }}>Inactive</option>
                                        </select>

                                        <label class="form-label">Region Status</label>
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
