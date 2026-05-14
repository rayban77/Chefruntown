@extends('admin.layouts.app',[ 'pageTitle' =>  'Dish Verification Center | Dishes' , 'activeGroup'  => 'verification_dish_center', 'activePage' => 'verify_dishes'])@section('content')
    <div class="container-fluid">
            <div class="row clearfix">

                <div class="col-xs-12 col-sm-12">
                    <div class="card">
                        <div class="body">
                            <div>
                                <ul class="nav nav-tabs" role="tablist">
                                    <li role="presentation" class="active"><a href="#home" aria-controls="home" role="tab" data-toggle="tab">Verification Information</a></li>
                                    <li role="presentation"><a href="#decline" aria-controls="decline" role="tab" data-toggle="tab">Decline</a></li>
                                </ul>

                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane fade in active" id="home">
                                        <div class="panel panel-default panel-post">
                                            <div class="panel-heading">
                                                <h3>User Information</h3>
                                            </div>
                                            <div class="panel-body">

                                            <div class="form-group">
                                                <label for="NameSurname" class="col-sm-2 control-label">Dish Name </label>
                                                <div class="col-sm-10">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control" readonly value="{{$verification->name}}" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="NameSurname" class="col-sm-2 control-label">Dish Description </label>
                                                <div class="col-sm-10">
                                                    <div class="form-line">
                                                        <input type="text" class="form-control"  readonly value="{{$verification->description}}" required>
                                                    </div>
                                                </div>
                                            </div>


                                        <form class="form-horizontal" action="{{ route('verify_dish_status',$verification) }}" method="post">@csrf
                                            <input type="hidden" required name="status" value="Approved"/>
                                            <div class="form-group">
                                                <div class="col-sm-offset-2 mt-3 col-sm-10">
                                                    <button type="submit" class="btn btn-danger">Approve</button>
                                                </div>
                                            </div>
                                        </form>
                                            </div>
                                        </div>
                                    </div>



                                    <div role="tabpanel" class="tab-pane fade in" id="decline">
                                        <form class="form-horizontal" action="{{ route('verify_dish_status',$verification) }}" method="post">@csrf

                                            <div class="form-group">
                                                <label for="InputExperience" class="col-sm-2 control-label">Reason for Decline</label>

                                                <div class="col-sm-10">
                                                    <div class="form-line">
                                                        <input type="hidden" required name="status" value="Declined"/>
                                                        <textarea class="form-control" id="InputExperience" name="comment" rows="5" placeholder="Tell the chef why his/her applicartion is not approved"></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-offset-2 col-sm-10">
                                                    <button type="submit" class="btn btn-danger">SUBMIT</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@stop
