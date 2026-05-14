@extends('admin.layouts.app',[ 'pageTitle' =>  'Dish  Center | Dishes' , 'activeGroup'  => 'approved_dish_center', 'activePage' => 'approved_dishes'])
@section('content')
     <div class="container-fluid">

            <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                Approved Dishes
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
                                            <th>Dish Id</th>
                                            <th>Chef Name</th>
                                            <th>Dish Name</th>
                                            <th>Dish Description</th>
                                            <th>Dish Category</th>
                                            <th>Dish Region</th>
                                            <th>Dish image</th>
                                            <th>Dish image2</th>
                                            <th>Dish Delivery Time</th>
                                            <th>Dish Price</th>
                                            <th>Creation Date</th>
                                            <th>Date Updated</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($approval as $approved)
                                        <tr>
                                            <td>{{$approved->id}}</td>
                                            <td>{{$approved->chef->fname}} {{$approved->chef->lname}}</td>
                                            <td>{{$approved->name}}</td>
                                            <td>{{$approved->description}}</td>
                                            <td>{{$approved->foodcategory_name}}</td>
                                            <td>{{$approved->region_name}}</td>
                                            <td>
                                                @if (!empty($approved->image))
                                                  <a href="{{ asset('Food_images/'.$approved->image) }}" target="_blank" class="btn btn-primary btn-block">Click to View Image</a>
                                                  {{--  <img src="{{ asset('Food_images/'.$approved->image) }}" style="width:60px;">  --}}
                                                @endif
                                            </td>
                                            <td>
                                                @if (!empty($approved->image2))
                                                    <a href="{{ asset('Food_images/'.$approved->image2) }}" target="_blank" class="btn btn-primary btn-block">Click to View Image</a>
                                                    {{--  <img src="{{ asset('Food_images/'.$approved->image2) }}" style="width:60px;">  --}}
                                                @endif
                                            </td>
                                            <td>{{$approved->delivery_time}}</td>
                                            <td>${{$approved->price}}</td>
                                            <td>{{$approved->created_at->format('M D , Y h:i:A')}}</td>
                                            <td>{{$approved->updated_at->format('M D , Y h:i:A')}}</td>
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
@stop
