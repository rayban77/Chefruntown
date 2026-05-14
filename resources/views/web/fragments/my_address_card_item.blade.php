<div class="card p-3 address_card {{ $classes ?? '' }}">
    <div class="row">
        <div class="col-12">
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
    </div>
</div>
