<!-- Link to external script -->
<link rel="stylesheet" href="{{ $chef_source }}/assets/sass/main.css">
<!-- Link to boostrap styling file-->
<link rel="stylesheet" href="{{ $chef_source }}/assets/sass/vendours/boostrap/css/bootstrap.css">

<!-- Fontawesome icons -->
<link rel="stylesheet" href="{{ $chef_source }}/assets/fonts/css/all.css">
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script src="https://cdn.ckeditor.com/ckeditor5/17.0.0/classic/ckeditor.js"></script>
<!-- Jquery Toast css -->
<link href="{{ my_asset('plugins/toast') }}/jquery.toast.min.css" rel="stylesheet" type="text/css" />
<style>
    .dash__tabs--food .row .col-lg-4:not(:last-child) {
        margin-right: 0;
    }

    small {
        font-size: 9px !important;
    }

    .dash__tabs-dish--counter {
        font-size: 1.2rem;
    }

    .dash__tabs--boxs {
        height: 15.8rem;
    }

    .search_btn {
        position: absolute;
        top: 0px;
        right: 10px;
        background-color: grey;
        padding: 5px;
    }

    .dish_image_item_area {
        padding: 5px;
    }

    .dish_image_item {
        background-size: cover;
        background-position: center;
        /* width: 200px; */
        height: 200px;
    }

    #filterImagesList {
        overflow: auto;
        max-height: 80vh;
    }

    .solid_outline {
        border-style: solid;
        border-width: 2px;
    }

    .dish_image_item_area .overlay {
        width: 20px;
        position: absolute;
        top: 5px;
        height: 20px;
        background-color: green;
    }

    .pendingStatusCard {
        background-color: beige;
    }

    .declinedStatusCard {
        border-color: rgb(235, 72, 72);
    }

    .activeStatusCard {
        border-color: rgb(29, 111, 218);
    }

    .completedStatusCard {
        border-color: green;
    }

    .align-left {
        text-align: left !important;
    }

    .floating_dish_btn {
        /* position: absolute; */
        /* bottom: 50px; */


    }

    .stage-item {
        font-size: 18px;
    }

    .trace-steps ul li.active::before {
        content: '';
        position: absolute;
        width: 15px;
        height: 15px;
        border: 1px solid #ffa803;
        background: #ffa803;
        border-radius: 50%;
    }

    .trace-steps li .steps-names {
        margin-left: 30px;
        line-height: 15px;
        font-size: 14px;
        font-weight: 500;
        color: #000;
    }

    .trace-steps:before {
        content: '';
        width: 1px;
        height: 100%;
        background-color: #ffa803;
        top: 0px;
        position: absolute;
        left: 7px;
    }

    .trace-steps {
        margin: 20px 0px;
        list-style: none;
        position: relative;
    }

    @media only screen and (max-width: 37.5em) {

        .modal-backdrop.show {
            display: none;
        }
    }

    .normal-text , .normal-text p {
        font-size: 16px !important;
    }

</style>
