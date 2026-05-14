<div class="card p-3 address_card {{ $classes ?? '' }}">
    <div class="row">
        <div class="col-12">
            <input type="radio" name="address_id" id="" value="{{ $address->id }}"  class="select_address_input">
            <b>{{ $address->name }}</b>
        </div>
        <div class="col-12">
            <p>
                {{ $address->apartment_no }},
                {{ $address->address }},
                {{ $address->street }},
                {{ $address->town }},
                {{ $address->town }},
                {{ $address->city }},
                {{ $address->state }},
                {{ $address->country }},
            </p>
        </div>
        <div class="col-6">
            <p><b>Delivery time:</b> 1 hour</p>
        </div>
        <div class="col-6">
            <p><b>Delivery fee:</b> Free</p>
        </div>
    </div>
</div>
