
    <!-- Bootstrap core CSS-->
    <link href="{{ $web_source }}/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="{{ $web_source }}/css/style.css" rel="stylesheet">
	<link href="{{ $web_source }}/css/responsive.css" rel="stylesheet">
    <link href="{{ $web_source }}/css/mega.menu.css" rel="stylesheet">
	<link href="{{ $web_source }}/css/thumbnail.slider.css" rel="stylesheet">
	<link href="{{ $web_source }}/css/datepicker.css" rel="stylesheet">
	<link href="{{ $web_source }}/css/bootstrap-select.css" rel="stylesheet">
	{{-- <link href="{{ $web_source }}/css/owlslider.css" rel="stylesheet"> --}}

	<!-- Owl Carousel for this template-->
	<link href="{{ $web_source }}/vendor/OwlCarousel/assets/owl.carousel.min.css" rel="stylesheet">
	{{-- <link href="{{ $web_source }}/vendor/OwlCarousel/assets/owl.theme.default.min.css" rel="stylesheet"> --}}

    <!-- Fontawesome styles for this template-->
    <link href="{{ $web_source }}/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
 <!-- Jquery Toast css -->
 <link href="{{asset('plugins/toast')}}/jquery.toast.min.css" rel="stylesheet" type="text/css" />
    <style>
        .logo-img img {
            width: 60px;
            max-height: 60px;
        }

        .resto-picy img {
            width: 60px;
            max-height: 60px;
        }

        .your-order h4 {
            margin-top: 0px;
        }

        .item-dt-left span{
            font-weight:bold;
        }

        i.cart_added{
            color: #ffa803;
        }

        .iconSizeMd i{
            font-size: 20px;
            margin: 0 auto;
        }

        /* Chrome, Safari, Edge, Opera */
        input.qty-control::-webkit-outer-spin-button,
        input.qty-control::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input.qty-control[type=number] {
            -moz-appearance: textfield;
        }

        .spinner{
            position: absolute;
            bottom: 115px;
        }

        .address_card b{
            font-weight: bold;
        }
        .tab-content-heading h4{
            float:unset;
        }

        .fl-r{
            float: right !important;
        }

        .close{
            color:red;
        }

        .top-img img {
            height: 180px;
        }

        .select_address_input{
            
        }

        .stars{
            --percent: calc(var(--rating) / 5 * 100%);
            display: inline-block;
            font-size: var(--star-size);
            font-family: Times;
            line-height: 1;
        }


        /* .jq-toast-single{
            z-index: 10000000;
        } */

        .yellow i{
            color: #ffa803;
        }


        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }

        /* Firefox */
        input[type=number] {
        -moz-appearance: textfield;
        }
    </style>
