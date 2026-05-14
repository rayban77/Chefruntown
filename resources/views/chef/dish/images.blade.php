@extends('chef.layouts.app' , ['title' => 'Dish Images' , 'activePage' => 'dishes'])
@section('content')

<div id="tab-3" class="dash__tabs  fl">
        @include('chef.layouts.flash_message')

        <div class="dash__content">
        <h1 class="dash__tabs--headings">Dish Images
            <span>
                <a href="#" data-toggle="modal" data-target="#add_dish_image_modal" class="btn btn-success" style="float:right">Add Image</a>
                @include('chef.fragments.modals.add_dish_image_modal' , ['dish' => $dish])
            </span>
        </h1>
        <div class="row">
            @foreach ($dish->images as $image)
                <div class="col-md-4">
                    @include('chef.fragments.dish_image_item' , ['image' => $image])
                </div>
            @endforeach
        </div>

    </div>
</div>


@endsection
