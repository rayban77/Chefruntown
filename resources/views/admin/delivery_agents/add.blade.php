@extends('admin.layouts.app',[ 'pageTitle' =>  'Add Agent' , 'activeGroup'  => 'users_management', 'activePage' => 'add'])
@section('content')
<div class="container-fluid">
            <div class="block-header">
                <h2>ADD AGeNT</h2>
            </div>

            <!-- #END# Vertical Layout -->
            <!-- Vertical Layout | With Floating Label -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                Create Agent
                            </h2>
                        </div>
                        <div class="body">

                            <form action="{{ route('admin.agents.store') }}" method="post" enctype="multipart/form-data"> {{csrf_field()}}
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" name="fname" id="fname" required class="form-control">
                                        <label class="form-label">Agent First Name</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" name="lname" id="lname" required class="form-control">
                                        <label class="form-label">Agent Last Name</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="email" name="email" id="email" required class="form-control">
                                        <label class="form-label">Agent Email</label>
                                    </div>
                                </div>

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" name="phone" id="phone" required class="form-control">
                                        <label class="form-label">Agent Phone Number</label>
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
