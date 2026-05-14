@extends('admin.layouts.app',[ 'pageTitle' =>  'Verification Center | Delivery Agents' , 'activeGroup'  => 'verification_center', 'activePage' => 'verify_delivery_agents'])
@section('content')
     <div class="container-fluid">

            <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                UNVERIFIED DELIVERY AGENTS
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
                                            <th>Action</th>
                                            <th>User Name</th>
                                            <th>Status</th>
                                            <th>Times Applied</th>
                                            <th>Application Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($verifications as $verification)
                                        <tr>
                                            <td><a href="{{ route('admin.verify_agent_info',$verification) }}" class="btn btn-outline-primary sm">View Info</a></td>
                                            <td>{{$verification->user->fname.' '.$verification->user->lname}}</td>
                                            <td>{{$verification->getStatus()}}</td>
                                            <td>{{$verification->apply_count}}</td>
                                            <td>{{$verification->created_at->format('D M d , Y h:i:A')}}</td>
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
