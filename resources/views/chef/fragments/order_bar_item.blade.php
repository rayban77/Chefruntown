@php
switch (strtolower($ordered_dish->status)) {
case "received":
$class = 'pendingStatusCard';
break;
case "confirmed":
$class = 'activeStatusCard';
break;
case "declined":
$class = 'declinedStatusCard';
break;
default:
$class = 'completedStatusCard';
break;
}
@endphp
<div class="dash__orders--request solid_outline {{ $class }}">
    <div class="dash__tabs-dish--counter">
        <span>{{ $ordered_dish->quantity }}</span>
    </div>
    <h2 class="dash__orders--food-name"><i class="fad fa-hat-chef"></i> {{ $ordered_dish->dish->name }} <br>
        <span>{{ date('jS \of F Y h:i:s A', strtotime($ordered_dish->created_at)) }}</span>
    </h2>
    <p class="dash__orders--food-cus">{{ $ordered_dish->user->fullname }} </p>
    <p class="dash__orders--food-caption">{{ $ordered_dish->user_comment }} </p>
    <div class="dash__orders--btnbox">
        @include('chef.fragments.modals.view_order_item_modal' , ['ordered_dish' => $ordered_dish])
        <button data-ripple class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-view" data-toggle="modal"
            data-target="#view_order_item_modal_{{ $ordered_dish->id }}">
            <i class="fal fa-eye"></i> Info
        </button>
        @if ($ordered_dish->status_int == $activeStatus)
            <form action="{{ route('chef.orders.update') }}" class="mr-2" method="post">@csrf
                <input type="hidden" name="order_item_id" value="{{ $ordered_dish->id }}" required>
                <input type="hidden" name="type" value="1" required>
                <button data-ripple class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-acc acceptBtn">
                    <i class="fal fa-check"></i> Accept
                </button>
            </form>
            <form action="{{ route('chef.orders.update') }}" class="ml-2" method="post">@csrf
                <input type="hidden" name="order_item_id" value="{{ $ordered_dish->id }}" required>
                <input type="hidden" name="type" value="0" required>
                <button data-ripple class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-dec">
                    <i class="fal fa-times"></i> Decline
                </button>
            </form>
        @else
            @php
            $dish = $ordered_dish->dish ?? "";
            $order = $ordered_dish->order ?? "";
            @endphp
            @include('chef.fragments.modals.view_order_item_modal' , ['order' => $ordered_dish])
            @include("chef.fragments.modals.track_order_item_modal" , ["ordered_dish" => $ordered_dish , "order" =>
            $order , "dish" => $dish])
            <button data-ripple class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-view btn-success"
                data-toggle="modal" data-target="#track_order_{{ $ordered_dish->id }}">
                <i class="fal fa-eye"></i> Track
            </button>
        @endif
    </div>
</div>
