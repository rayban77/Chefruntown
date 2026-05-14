<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://js.stripe.com/v3/"></script>

    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500;600&display=swap" rel="stylesheet">


	<!-- Favicon -->
	<link href="{{ $favicon_img }}" rel="shortcut icon" type="image/x-icon"/>

    <title>Chefruntown | {{$title ?? ''}} </title>
    @include('web.layouts.includes.style')
    @include('web.layouts.includes.header')
</head>

<body>
    @yield('content')
    @include('sweet::alert')
    @include('web.layouts.includes.footer')
    @include('web.layouts.includes.scripts')

</body>
</html>
