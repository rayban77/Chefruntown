<div class="section-modals-box section-modals-box-food">
    <i data-ripple class="fal fa-times close closeModal"></i>
    <h2 class="section-modals--heading">Create Food</h2>
    <form action="{{ route('chef.submitFood') }}" method="post" class="form" id="add_food_form" enctype="multipart/form-data"> {{csrf_field()}}
        <div class="form__box">
            <label for="name">Name of Meal</label>
            <div class="form__input-box">
                <input type="text" placeholder="Jollof Rice" name="name" class="form__input" id="name" />
                <i class="fad fa-edit"></i>
            </div>
        </div>

        <div class="form__box">
            <label for="name">Description of Meal</label>
            <div class="form__input-box">
                <textarea id="editor" name="description" class="form-form__input"></textarea>
                <i class="fad fa-edit"></i>
            </div>
        </div>

        <div class="form__box">
            <label for="name">Region</label>
            <div class="form__input-box form__input-box-1">
                <i class="fal fa-angle-down"></i>
                <select id="regions" name="region_id">
                    <option value="" disabled selected> Select Region</option>
                    @foreach ($regions as $region)
                        <option value="{{$region['id']}}" data-url="{{route('region_food_categories' , $region['id'])}}">{{$region['name']}}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form__box">
            <label for="name">Category</label>
            <div class="form__input-box form__input-box-1">
                <i class="fal fa-angle-down"></i>
                <select id="food_cats" name="food_cat_id"></select>
            </div>
        </div>


        <div class="form__box">
            <label for="name">Price <span>$(10 - 1000)</span></label>
            <div class="slidecontainer">
                <input type="range" min="10" max="1000" value="50" class="slider" id="myRange">
            </div>
            <div class="form__input-box">
                <input type="number" value="0" name="price" class="form__input" id="demo" />
                <i class="fad fa-dollar-sign"></i>
            </div>
        </div>


        <div class="form__box">
            <label for="name">Estimated Cooking Time</label>
            <div class="form__input-box form__input-box-1">
                <i class="fal fa-angle-down"></i>
                <select id="delivery_time" name="delivery_time">
                    <option value="" disabled selected> Select Time</option>
                    @foreach ($delivery_times as $key => $value)
                        <option value="{{$key}}" >{{$value}}</option>
                    @endforeach
                </select>
            </div>
        </div>



        <div class="form__box" data-ripple>
            <input type="submit" value="Save" class="form__input__btn">
        </div>
    </form>
</div>
