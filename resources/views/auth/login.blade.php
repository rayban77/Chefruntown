@extends('web.layouts.app' , ['title' => 'Login'])

@section('content')
<!--title-bar start-->
<section class="title-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="left-title-text">
                <h3>Login Now</h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="right-title-text">
                    <ul>
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Login Now</li>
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
                        <img src="https://i.pinimg.com/originals/f9/98/0f/f9980fdb73ff0acc69d70a8997acb5fa.gif" alt="" class="login-bg rounded-full">
                        <h1 class="login-title">Login Now</h1>
                            <form method="POST" action="{{ route('login') }}" class="login-form-box">
                                @csrf
                                <div class="login-form">
                                    <div class="login-logo">
                                        <a href="#"><img src="images/login-register/logo.svg" alt=""></a>
                                    </div>
                                    <div class="social-btns">
                                        <button class="google-btn"><a href="{{ url('/auth/redirect') }}"><i class="fab fa-google"></i>Login with Google</a></button>
                                    </div>
                                    <div class="or">
                                        <p> Or </p>
                                    </div>
                                    <div class="form-group">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="Type Email">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required id="password" placeholder="Password">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <button type="submit" class="login-btn btn-link">Login Now</button>
                                    <div class="forgot-password">
                                        @if (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}">
                                                {{ __('Forgot Your Password?') }}
                                            </a>
                                        @endif
                                        <p>Don’t have an account? <a href="{{ route('register') }}"><span style="color:#ffa803;">- Register Now</span></a></p>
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
