@extends('chef.layouts.app' , [ 'title' => '' , 'activePage' => 'dishes' ])
@section('content')

<div id="tab-3" class="dash__tabs  fl">
        @include('chef.layouts.flash_message')
        <div class="dash__content">
        <h1 class="dash__tabs--headings">Add Dish</h1>
        <form action="{{ route('chef.dishes.store')}}" method="post" id="add_food_form"> @csrf
            <div class="row">
                <div class="col-md-4">
                    <label class="dash__tabs--labels">Name of Meal</label>
                    <input type="text" placeholder="Jollof Rice" name="name" required class="dash__tabs--inputs">
                </div>
                <div class="col-md-8">
                    <label class="dash__tabs--labels">Description of Meal</label>
                    <input type="text" name="description" placeholder="Briefly describe the dish" class="dash__tabs--inputs">
                </div>

                <div class="col-md-6">
                    <label class="dash__tabs--labels">Region</label>
                    <select id="regions" name="region_id" class="dash__tabs--inputs">
                        <option value="" disabled selected> Select Region</option>
                        @foreach ($regions as $region)
                            <option value="{{$region->id}}" data-url="{{ route('region_food_categories' , $region->id) }}">{{$region->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="dash__tabs--labels">Category</label>
                    <select id="food_cats" name="food_cat_id" class="dash__tabs--inputs"></select>
                </div>

                <div class="col-md-6">
                    <label class="dash__tabs--labels" for="name">Price <span id="priceRange"></span></label>
                    <input type="number" name="price" min="" max="" id="categoryPriceInput" class="dash__tabs--inputs">
                </div>
                <div class="col-md-6">
                    <label class="dash__tabs--labels">Estimated Cooking Time</label>
                    <select id="delivery_time" name="delivery_time" class="dash__tabs--inputs">
                        <option value="" disabled selected> Select Time</option>
                        @foreach ($delivery_times as $key => $value)
                            <option value="{{$key}}" >{{$value}}</option>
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
