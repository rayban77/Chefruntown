@extends('web.layouts.app' , ['title' => 'Reset Password'])

@section('content')

<!--title-bar start-->
<section class="title-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="left-title-text">
                <h3>{{ __('Reset Password') }}</h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="right-title-text">
                    <ul>
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('Reset Password') }}</li>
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
                <h1>{{ __('Reset Password') }}</h1>
                <div class="login-container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="login-form">
                                    <div class="login-logo">
                                        <a href="index.html"><img src="images/login-register/logo.svg" alt=""></a>
                                    </div>
                                    <div class="create-text"><h4>{{ __('Reset Password') }}</h4></div>
                                    <div class="form-group">
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email Address" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" name="password" required autocomplete="new-password">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password">
                                    </div>
                                    <button type="submit" class="login-btn btn-link">
                                        {{ __('Reset Password') }}
                                    </button>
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
