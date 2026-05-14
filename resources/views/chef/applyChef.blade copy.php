<!DOCTYPE html>
<html lang="en">
    @php($user = Auth::User())
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="{{asset('chef/assets/img/logo-2.png') }}" type="image/x-icon">

    <title>ChefRunTown.com</title>

    @include('chef.includes.style')
</head>

<body>
<main class="start container">

    <div class="dash__tabs--container">
        <div class="dash">
            <div class="dash__content">
                @if (Session::has('error_msg'))
                    <p id="alert_error" style="display:none">{!! session('error_msg') !!}</p>
                @endif
                @if (Session::has('success_msg'))
                    <p id="alert_success" style="display:none">{!! session('success_msg') !!}</p>
                @endif



                <div id="formArea">
                    <div class="dash__tabs--profileBox">
                        <h1 class="dash__tabs--headings">Apply to work with us</h1>
                        <h2 class="dash__tabs--name"><i class="fad fa-hat-chef"></i> {{$user->fname}} {{$user->lname}}</h2>
                        <h3 class="dash__tabs--position"><span>Position:</span> Chef</h3>
                    </div>
                    <form action="{{ route('chef.apply.submit') }}" id="chefApplyForm" method="post" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-lg-6">
                                <label class="dash__tabs--labels">Clear Selfie Picture</label>
                                <input type="file" value="Selfie" name="selfie" id="" required class="dash__tabs--inputs">
                            </div>
                            <div class="col-lg-6">
                                <label class="dash__tabs--labels">Social No.</label>
                                <input type="number" name="social_no" value="Social No." class="dash__tabs--inputs">
                            </div>

                            <div class="col-lg-6">
                                <label class="dash__tabs--labels">Id Card</label>
                                <input type="file" name="id_card" value="Id Card" class="dash__tabs--inputs">
                            </div>
                            <div class="col-lg-6">
                                <label class="dash__tabs--labels">Date of Birth </label>
                                <select type="text" name="dob" class="dash__tabs--inputs" style="height: 45px" required>
                                    <option value="" disabled selected></option>
                                    @for($i=0,$d=(date("Y")-18);$i<=40;$i++)
                                        <option value="{{$d-$i}}">{{$d-$i}}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-lg-6">
                                <label class="dash__tabs--labels">Alternative Phone</label>
                                <input type="number" name="phone_2" value="Alternative Phone" class="dash__tabs--inputs">
                            </div>
                            <div class="col-lg-6">
                                <label class="dash__tabs--labels">Kitchen Address</label>
                                <textarea name="kitchen_address" class="dash__tabs--inputs"></textarea>
                            </div>
                            <a href="{{ route('homepage') }}" class="btn btn-primary ">Go to homepage</a>
                           <button type="submit" class="btn btn-success dash__tabs--btn">Submit</button>
                        </div>
                    </form>
                </div>
                <div class="text-center d-none" id="responseArea">
                    <h1 class="dash__tabs--headings mt-5">
                        Your request has been received! .
                    </h1>
                    <h3>
                        Please wait while the admin processes your request.
                    </h3>
                    <a href="{{ route('homepage') }}" class="btn btn-primary mt-3">Go to homepage</a>
                </div>
            </div>
        </div>

    </div>

</main>
 @include('chef.includes.script')
</body>

</html>
