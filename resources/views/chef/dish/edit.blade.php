@extends('chef.layouts.app' , ['title' => 'Edit Dish' , 'activePage' => 'dishes'])
@section('content')
{{-- @dd($regions) --}}
<div id="tab-3" class="dash__tabs  fl">
        @include('chef.layouts.flash_message')
        <div class="dash__content">
        <h1 class="dash__tabs--headings">Edit Dish
            <span style="float:right"><a href="{{ route('chef.image.show' , $dish->id )}}" class="btn btn-sm btn-primary">Edit Images</a></span>
        </h1>
        <form action="{{ route('chef.dishes.update' , $dish->id )}}" method="post" id="add_food_form"> @csrf @method('put')
            <div class="row">
                <div class="col-md-4">
                    <label class="dash__tabs--labels">Name of Meal</label>
                    <input type="text" placeholder="Jollof Rice" name="name" value="{{ $dish->name }}" required class="dash__tabs--inputs">
                </div>
                <div class="col-md-8">
                    <label class="dash__tabs--labels">Description of Meal</label>
                    <input type="text" name="description" placeholder="Briefly describe the dish" value="{{ $dish->description }}" class="dash__tabs--inputs">
                </div>

                <div class="col-md-6">
                    <label class="dash__tabs--labels">Region</label>
                    <select id="regions" name="region_id" class="dash__tabs--inputs">
                        <option value="" disabled selected> Select Region</option>
                        @foreach ($regions as $region)
                            <option value="{{$region->id }}" {{ $dish->region->id == $region->id ? 'selected' : '' }} data-url="{{ route('region_food_categories' , $region->id) }}">{{$region->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="dash__tabs--labels">Category</label>
                    <select id="food_cats" name="food_cat_id" class="dash__tabs--inputs">
                        <option value="{{ $dish->category->id }}">{{ $dish->category->name }}</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="name">Price <span>$(10 - 1000)</span></label>
                    <input type="number" name="price" value="{{ $dish->price }}"  class="dash__tabs--inputs">
                </div>
                <div class="col-md-6">
                    <label class="dash__tabs--labels">Estimated Cooking Time</label>
                    <select id="delivery_time" name="delivery_time" class="dash__tabs--inputs">
                        <option value="" disabled selected> Select Time</option>
                        @foreach ($delivery_times as $key => $value)
                            <option value="{{$key}}" {{ $dish->delivery_time == $key ? 'selected' : '' }} >{{$value}}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary dash__tabs--btn" data-ripple>Save</button>
            </div>
        </form>
    </div>
    <div class="row">
        <div class="col-md-3">

        </div>
    </div>
</div>


@endsection
