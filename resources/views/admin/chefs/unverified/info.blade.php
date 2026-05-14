@extends('admin.layouts.app',[ 'pageTitle' =>  'Verification Center | Chefs' , 'activeGroup'  => 'verification_center', 'activePage' => 'verify_chefs'])@section('content')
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
                                            <div class="panel-heading mb-4">
                                                <h3>User Information</h3>
                                            </div>
                                            <div class="panel-body">

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="NameSurname" class="col-sm-3 control-label">First Name </label>
                                                            <div class="col-sm-9">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control" readonly value="{{$verification->user->fname}}" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="NameSurname" class="col-sm-3 control-label">Last Name </label>
                                                            <div class="col-sm-9">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"  readonly value="{{$verification->user->lname}}" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">

                                                        <div class="form-group">
                                                            <label for="Email" class="col-sm-3 control-label">Email</label>
                                                            <div class="col-sm-9">
                                                                <div class="form-line">
                                                                    <input type="email" class="form-control" readonly value="{{$verification->user->email}}" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">

                                                        <div class="form-group">
                                                            <label for="NameSurname" class="col-sm-3 control-label">Phone No </label>
                                                            <div class="col-sm-9">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"  readonly value="{{$verification->phone}}" required>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="NameSurname" class="col-sm-3 control-label">Phone No 2</label>
                                                            <div class="col-sm-9">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"  readonly value="{{$verification->phone_2}}" required>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="NameSurname" class="col-sm-2 control-label">Social Security No </label>
                                                            <div class="col-sm-10">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"  readonly value="{{$verification->social_no}}" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- <div class="col-md-4">

                                                        <div class="form-group">
                                                            <label for="NameSurname" class="col-sm-3 control-label">Date of Birth </label>
                                                            <div class="col-sm-9">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"  readonly value="{{$verification->dob}}" required>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div> --}}

                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="NameSurname" class="col-sm-3 control-label">Country </label>
                                                            <div class="col-sm-9">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"  readonly value="{{ optional($verification->country)->name }}" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="NameSurname" class="col-sm-3 control-label">State </label>
                                                            <div class="col-sm-9">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"  readonly value="{{ optional($verification->state)->name }}" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="NameSurname" class="col-sm-3 control-label">City </label>
                                                            <div class="col-sm-9">
                                                                <div class="form-line">
                                                                    <input type="text" class="form-control"  readonly value="{{ optional($verification->city)->name }}" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="InputExperience" class="col-sm-2 control-label">Kitchen Address</label>
                                                            <div class="col-sm-10">
                                                                <div class="form-line">
                                                                    <textarea class="form-control"rows="5" >{{$verification->kitchen_address}}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="col-sm-offset-2 col-sm-9">
                                                            <div class=" col-sm-6">
                                                                <a href="{{ asset('Selfie_images/'.$verification->selfie) }}" class="btn btn-primary btn-block">Click to View Selfie</a>
                                                            </div>
                                                            <div class=" col-sm-6">
                                                                <a href="{{ asset('IdCard_images/'.$verification->id_card) }}" class="btn btn-primary btn-block">Click to View ID</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>








                                            <form class="form-horizontal" action="{{ route('admin.verify_chef_status',$verification) }}" method="post">@csrf
                                                <input type="hidden" required name="status" value="{{ $activeStatus }}"/>
                                                <div class="form-group">
                                                    <div class="col-sm-offset-2 mt-3 col-sm-9">
                                                        <button type="submit" class="btn btn-danger">Approve</button>
                                                    </div>
                                                </div>
                                            </form>
                                                </div>
                                            </div>
                                        </div>



                                    <div role="tabpanel" class="tab-pane fade in" id="decline">
                                        <form class="form-horizontal" action="{{ route('admin.verify_chef_status',$verification) }}" method="post">@csrf

                                            <div class="form-group">
                                                <label for="InputExperience" class="col-sm-3 control-label">Reason for Decline</label>

                                                <div class="col-sm-9">
                                                    <div class="form-line">
                                                        <input type="hidden" required name="status" value="{{ $declinedStatus }}"/>
                                                        <textarea class="form-control" id="InputExperience" name="comment" rows="5" placeholder="Tell the chef why his/her applicartion is not approved"></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-offset-2 col-sm-9">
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
