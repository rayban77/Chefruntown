@extends('admin.layouts.app',[ 'pageTitle' =>  ' Food Categoies' , 'activeGroup'  => 'food_cats', 'activePage' => 'all'])
@section('content')
<div class="container-fluid">
            <div class="block-header">
                <h2>ALL FOOD CATEGORIES</h2>
            </div>

            <!-- #END# Vertical Layout -->
            <!-- Vertical Layout | With Floating Label -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                    <div class="card">
                        <div class="header">
                            <h2>
                               Food Categories
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_vert</i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-exportable">  <!-- js-basic-example -->
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Region Name</th>
                                            <th>Category Name</th>
                                            <th>Description</th>
                                            <th>Image</th>
                                            <th>Lowest Price</th>
                                            <th>Highest Price</th>
                                            <th>Status</th>
                                            <th>Creation Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories as $category)
                                        <tr>
                                            <td>{{$category->id}}</td>
                                            <td>{{$category->region->name}}</td>
                                            <td>{{$category->name}}</td>
                                            <td>{{$category->description}}</td>

                                            <td>
                                                @if (!empty($category->image))
                                                  <img src="{{ $category->getImage() }}" style="width:60px;">
                                                @endif
                                              </td>
                                            {{-- <td>{{$category->image}}</td> --}}
                                            <td>${{$category->lowest_price}}</td>
                                            <td>${{$category->highest_price}}</td>
                                            <td>{{$category->getStatus()}}</td>
                                            <td>{{$category->created_at->format('D M , Y h:i:A')}}</td>
                                            <td class="center"><a href="{{ route('admin.categories.edit',$category->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                                <a href="{{ route('admin.categories.destroy',$category->id) }}" class="btn btn-danger btn-sm">Delete</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@stop
