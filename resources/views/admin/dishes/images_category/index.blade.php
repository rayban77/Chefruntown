@extends('admin.layouts.app',[ 'pageTitle' =>  'Dish Verification Center | Dishes' , 'activeGroup'  => 'verification_dish_center', 'activePage' => 'verify_dishes'])
@section('content')
     <div class="container-fluid">

            <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                DISH IMAGE CATEGORIES
                                <span class="fr">
                                    <a href="" data-toggle="modal" data-target="#add" class="btn btn-primary btn-sm">Add Category</a>
                                </span>
                            </h2>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-exportable">  <!-- js-basic-example -->
                                    <thead>
                                        <tr>
                                            <th>Category Name</th>
                                            <th>Status</th>
                                            <th>Creation Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories as $category)
                                        <tr>
                                            <td>{{$category->name}}</td>
                                            <td>{{ $category->getStatus() }}</td>
                                            <td>{{$category->created_at->format('M D , Y h:i:A')}}</td>
                                            <td><a href="" data-toggle="modal" data-target="#edit_{{ $category->id }}" class="btn btn-outline-primary sm">Edit</a></td>
                                            <div class="modal fade" tabindex="-1" id="edit_{{ $category->id }}" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-md">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4>Edit Dish Image Category</h4>
                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="{{  route('admin.image.categories.update' , $category->id) }}" method="post">
                                                            @csrf
                                                            @method('put')
                                                                <div class="form-row">
                                                                    <div class="form-group col-md-6">
                                                                        <label for="">Name</label>
                                                                        <input type="text" class="form-control" value="{{ $category->name }}" id="" name="name" placeholder="e.g. Rice">
                                                                    </div>
                                                                    <div class="form-group col-md-4">
                                                                        <label for="">Status</label>
                                                                       <select  class="form-control" id="" value="{{ $category->status }}" name="status"  required>
                                                                           <option value="" disabled selected >Select Option</option>
                                                                           <option value="{{ $activeStatus }}" {{ $category->status == $activeStatus ? 'selected' : '' }}> Visible </option>
                                                                           <option value="{{ $inactiveStatus }}" {{ $category->status == $inactiveStatus ? 'selected' : '' }}> Disabled </option>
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
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
                        <h4>Add Dish Image Category</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
                    </div>
                    <div class="modal-body">
                        <form action="{{  route('admin.image.categories.store') }}" method="post">
                        @csrf
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="">Name</label>
                                    <input type="text" class="form-control" id="" name="name" placeholder="e.g. Pizza">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="">Status</label>
                                   <select name="status" class="form-control" id="">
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
