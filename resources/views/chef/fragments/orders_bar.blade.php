
<div class="dash__orders fr">
    @if (!empty($data = json_decode(json_encode(getChefSidebarOrders()))))
        @if ($data->all_count > 0)
            @if ($data->processing_count > 0)
                <h1 class="dash__tabs--headings dash__orders--heading">Processing Orders</h1>
                <div class="dash__orders--box dash__orders--chef">
                    @foreach ($data->processing_orders as $order)
                        @include('chef.fragments.order_bar_item' , ['order' => $order])
                    @endforeach
                </div>
            @endif

            <br>

            @if ($data->pending_count > 0)
                <h1 class="dash__tabs--headings dash__orders--heading">Pending Orders</h1>
                <div class="dash__orders--box dash__orders--chef">
                    @foreach ($data->pending_orders as $order)
                        @include('chef.fragments.order_bar_item' , ['ordered_dish' => $order])
                    @endforeach
                </div>
            @endif
        @else
            <div class="text-center mt-3">
                <h2>No orders at the moment!</h2>
            </div>
        @endif
    @endif
</div>
