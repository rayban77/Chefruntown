@extends('chef.layouts.app' , ['title' => '' , 'activePage' => 'orders'])
@section('content')
    <div class="dash__tabs  fl" id="tab-1">

    <div class="dash__content">

        <div class="dash__tabs--food" id="orders">
            <h1 class="dash__tabs--headings">Your Orders</h1>
            @if (count($orderItems) > 0)
                <div class="row">
                    @foreach ($orderItems as $ordered_dish)
                        <div class="col-md-4">
                            @include('chef.fragments.order_bar_item' , ['ordered_dish' => $ordered_dish])
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center mt-5">
                    No orders at the moment!
                </div>
            @endif
        </div>
    </div>
</div>


@endsection
