@extends('web.layouts.app' , ['title' => 'Register'])

@section('content')

<!--title-bar start-->
<section class="title-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="left-title-text">
                <h3>Register Now</h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="right-title-text">
                    <ul>
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Register Now</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--title-bar end-->
<!--login-and-register start-->
<section class="login_register">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="login-container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-12">
                        <img src="https://cdn.lowgif.com/full/74600c378a7ba951-post-holiday-happiness-by-valentin-kirilov-dribbble.gif" alt="" class="login-bg rounded-full">
                        <h1 class="login-title">Register Now</h1>
                            <form method="POST" action="{{ route('register') }}">@csrf
                                <div class="login-form">
                                    <!-- <div class="login-logo">
                                        <a href="index.html"><img src="images/login-register/logo.svg" alt=""></a>
                                    </div> -->
                                    <div class="create-text"><h4></h4></div>
                                    <div class="form-row pt-10">
                                        <div class="form-group col-md-6">
                                            <input type="text" class="form-control @error('fname') is-invalid @enderror" id="fname" value="{{ old('fname') }}" required name="fname" placeholder="First Name">
                                            @error('fname')
                                                <span class="" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <input type="text" class="form-control @error('lname') is-invalid @enderror" id="lname" value="{{ old('lname') }}" required name="lname" placeholder="Last Name">
                                            @error('lname')
                                                <span class="" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required value="{{ old('email') }}" placeholder="Email Address">
                                        @error('email')
                                            <span class="" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" minlength="8" placeholder="Password" required>
                                        @error('password')
                                            <span class="" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control" id="confirm_password" name="password_confirmation" minlength="8" placeholder="Confirm Password" required>
                                    </div>

                                    <button type="submit" class="login-btn btn-link">Register Now</button>
                                    <div class="forgot-password">
                                        <p>If you have an account?<a href="{{ route('login') }}"><span style="color:#ffa803;"> - Login Now</span></a></p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--login-and-register end-->
@endsection
