<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="{{ asset('chef/assets/img/logo-2.png') }}" type="image/x-icon">

    <title>ChefRunTown.com</title>

    @include('chef.includes.style')
</head>
<body>

    @include('chef.includes.navbar')
    <section class="section-modals">
        <div id="overlay"></div>
        @include('chef.fragments.notifications')
        @include('chef.fragments.order_status_modal')
    </section>
    <main class="start">
        @include('chef.includes.side_nav')
        <div class="dash__tabs--container">
            @yield('content')
            @include('chef.fragments.orders_bar')
        </div>
    </main>
    @include('sweet::alert')

    @include('chef.includes.script')
</body>

</html>
