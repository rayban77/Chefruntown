@extends('chef.layouts.app' , ['title' => '' , 'activePage' => 'dishes'])
@section('content')
    <div class="dash__tabs  fl" id="tab-1">
    @include('chef.layouts.flash_message')
    <div class="dash__content">
       

        <div class="dash__tabs--food" id="orders">
            <div class="d-flex justify-content-between">
                <h1 class="dash__tabs--headings">Your Dishes</h1>
                <a href="{{ route('chef.dishes.create')}}" class="btn btn-danger btn-xs mb-4" data-ripple>
                    <i class="fal fa-plus"></i>
                    <b class="">Add Food</b>
                </a>
            </div>
                <div class="row">
                    @foreach ($dishes as $dish)
                    @include('chef.fragments.dish_item' ,[ 'dish' => $dish ])
                    @endforeach
            </div>
        </div>
    </div>
</div>


@endsection
