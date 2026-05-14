@extends('web.layouts.app' , ['title' => 'User Settings'])

@section('content')
    <section class="title-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="left-title-text">
                    <h3>My Account</h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="right-title-text">
                        <ul>
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item"><a href="my_profile_dashbord.html">My Account</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Setting</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--title-bar end-->
    <!--my-account start-->
    <section class="my-account">
        <div class="profile-bg">
        <div class="profile-bg--user" style="background-image: url({{ asset($user->avatar) }})"></div>
            <div class="my-Profile-dt">
                <div class="container">
                    <div class="row">
                        <div class="container">
                            <div class="profile-dpt">
                                @if (!empty($user->avatar))
                                    <img src="{{ asset($user->avatar) }}" alt="" class="obj-fit" />
                                    @else
                                    <img src="{{ $web_source }}/images/profile/dp-1.jpg" alt="">
                                @endif
                            </div>
                            <div class="profile-all-dt">
                                <div class="profile-name-dt">
                                    <h1>{{ Auth::user()->fname }} {{ Auth::user()->lname }}</h1>
                                    <p><span><i class="fas fa-user-alt"></i></span>{{ Auth::user()->role }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--my-account end-->
    <!--my-account-tabs start-->
    <section class="all-profile-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-4 col-12">
                    <div class="left-tab-links">
                        <div class="nav nav-pills nav-stacked nav-tabs ui vertical menu fluid">
                            <a href="#edit-profile"  data-toggle="tab" class="item user-tab cursor-pointer active">Edit Profile</a>
                            <a href="#change-password" data-toggle="tab" class="item user-tab cursor-pointer">Change Password</a>
                            <a href="#delete-account" data-toggle="tab" class="item user-tab cursor-pointer" id="bookmarks" data-tab="bookmarks">Deactivate Account</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="tab-content">
                        <div class="tab-pane active" id="edit-profile">
                            <div class="timeline">
                                <div class="tab-content-heading">
                                    <h4>Profile Information</h4>
                                    <a href="{{ route('user.dashboard') }}"><i class="fas fa-arrow-left mr-1"></i> Back to Profile</a>
                                </div>
                                <div class="edit-profile">
                                    <form action="{{ route('user.updateProfile') }}" enctype="multipart/form-data" method="post">{{csrf_field()}}
                                        <div class="setting-dt">
                                            <h4>Avatar</h4>
                                            <div class="avtar">
                                                @if (!empty($user->avatar))
                                                    <img src="{{ asset($user->avatar) }}" alt="profile-bg" />
                                                    @else
                                                    <img src="{{ $web_source }}/images/profile/avatar.jpg" alt="">
                                                @endif
                                            </div>
                                            <div class="upload-avatar">
                                                <div class="input-heading">Upload a New Avatar*</div>
                                                <div class="input-container">
                                                    <input class="file-upload-input" name="avatar" type="file" onchange="readURL(this);" accept="image/*">
                                                    <button class="browse-btn">
                                                    Choose File
                                                    </button>
                                                    <span class="file-info">Upload a file</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="nameUser">First Name*</label>
                                            <input type="text" class="video-form" id="fname" name="fname" value="{{ $user->fname }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="nameUser">Last Name*</label>
                                            <input type="text" class="video-form" id="lname" name="lname" value="{{ $user->lname }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="emailAddress">Email Address*</label>
                                            <input type="text" class="video-form" readonly id="emailAddress"name="email" value="{{ $user->email }}">
                                        </div>
                                        <div class="form-group">
                                            <label for="telPhone">Phone Number*</label>
                                            <input type="tel" class="video-form" id="telPhone" name="phone" value="{{ $user->phone }}" required>
                                        </div>
                                        <button type="submit" class="change-btn btn-link">Save Changes</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="change-password">
                            <div class="timeline">
                                <div class="tab-content-heading">
                                    <h4>Change Password</h4>
                                    <a href="{{ route('user.dashboard') }}"><i class="fas fa-angle-double-left"></i>Back to Profile</a>
                                </div>
                                <div class="edit-profile">
                                    <form action="{{ route('user.changePassword')}}" method="post">{{ csrf_field() }}
                                        <div class="form-group">
                                            <label for="OldPassword">Current Password*</label>
                                            <input type="password" class="form-control" name="current-password" id="current-password" required placeholder="Enter Current Password">
                                            @if ($errors->has('current-password'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('current-password') }}</strong>
                                                    </span>
                                            @endif
                                                <br>
                                                <input type="checkbox" onclick="myFunction4()">&nbsp;&nbsp;Show Password
                                        </div>
                                        <div class="form-group">
                                            <label for="newPassword">New Password*</label>
                                            <input type="password" class="form-control" name="new-password" id="new-password" placeholder="Enter New Password" required>
                                            @if ($errors->has('new-password'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('new-password') }}</strong>
                                                    </span>
                                            @endif
                                            <br>
                                            <input type="checkbox" onclick="myFunction2()">&nbsp;&nbsp;Show Password
                                        </div>
                                        <div class="form-group">
                                            <label for="confirmPassword">Confirm Password*</label>
                                            <input type="password" class="form-control" name="new-password_confirmation" id="new-password-confirm" placeholder="New Password (Confirm)" required>
                                            <br>
                                            <input type="checkbox" onclick="myFunction3()">&nbsp;&nbsp;Show Password
                                        </div>
                                        <button type="submit" class="change-btn btn-link">Change Password</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="delete-account">
                            <div class="timeline">
                                <div class="tab-content-heading">
                                    <h4>Deactivate Account</h4>
                                    <a href="{{ route('user.dashboard') }}"><i class="fas fa-angle-double-left"></i>Back to Profile</a>
                                </div>
                                <div class="edit-profile">
                                    <form method="POST" action="{{ route('user.deactivateAccount') }}">@csrf
                                        <div class="form-group">
                                            <label for="yourPassword">Your Password*</label>
                                            <input type="password" name="password" class="video-form" id="yourPassword" placeholder="Enter Your Password">
                                            @if ($errors->has('password'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('password') }}</strong>
                                                    </span>
                                            @endif
                                        </div>
                                        <button type="submit" class="change-btn btn-link">Deactivate Account</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
