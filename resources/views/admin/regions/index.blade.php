@extends('admin.layouts.app',[ 'pageTitle' =>  'Food Regions' , 'activeGroup'  => 'regions', 'activePage' => 'all'])
@section('content')
<div class="container-fluid">

            <!-- #END# Vertical Layout -->
            <!-- Vertical Layout | With Floating Label -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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

                    <div class="card">
                        <div class="header">
                            <h2>
                                View Regions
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
                                            <th>Name</th>
                                            <th>Continent</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th>Creation Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($regions as $region)
                                        <tr>
                                            <td>{{$region->id}}</td>
                                            <td>{{$region->name}}</td>
                                            <td>{{ getAllContinents($region->continent) }}</td>
                                            <td>
                                                @if (!empty($region->image))
                                                  <img src="{{ $region->getImage()  }}" style="width:60px;">
                                                @endif
                                            </td>
                                            <td>{{$region->getStatus()}}</td>
                                            <td>{{$region->created_at->format('D M , Y h:i:A')}}</td>
                                            <td class="center"><a href="{{ route('admin.regions.edit',$region->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                                {{-- <a id="delReg" href="{{ route('delete',$region->id) }}" class="btn btn-danger btn-sm">Delete</a> --}}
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
