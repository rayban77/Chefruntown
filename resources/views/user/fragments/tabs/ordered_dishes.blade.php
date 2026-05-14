<div class="tab-pane" id="my-orders">
    <div class="timeline">
        <div class="tab-content-heading">
            <h4>My Orders</h4>
        </div>
        <div class="my-orders">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="my-checkout">
                        <div class="table-responsive">
                            <table class="table  table-bordered">
                                <thead>
                                    <tr>
                                        <td class="td-heading">Meal</td>
                                        <td class="td-heading">Qty</td>
                                        <td class="td-heading">Price</td>
                                        <td class="td-heading">Status</td>
                                        <td class="td-heading">Action</td>

                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($ordered_dishes->data as $ordered_dish)
                                        @php
                                        $dish = $ordered_dish->dish ?? "";
                                        $order = $ordered_dish->order ?? "";
                                        @endphp
                                        {{-- @dd($ordered_dish) --}}
                                       
                                        <tr>
                                            <td>
                                                <div class="checkout-thumb-2">
                                                    <a href="{{ $dish->detail_url ?? '' }}">
                                                        <img src="{{ $dish->default_image ?? '' }}" class="img-responsive"
                                                            alt="thumb" title="thumb">
                                                    </a>
                                                </div>
                                                <div class="name-dt">
                                                    <a href="{{ $dish->detail_url ?? '' }}">
                                                        <h4>{{ $dish->name ?? '' }}</h4>
                                                    </a>
                                                    <a href="{{ $dish->chef->profile_url ?? '' }}">
                                                        <p>{{ $dish->chef->display_name ?? '' }}</p>
                                                    </a>

                                                </div>
                                            </td>
                                            <td class="td-content">{{ $ordered_dish->quantity ?? '' }}</td>
                                            <td class="td-content">{{ $ordered_dish->price_f ?? '' }}</td>
                                            <td class="td-content">{{ $ordered_dish->status ?? '' }}</td>
                                            <td>
                                                <button type="button" class="trace-btn btn-link mb-2" data-toggle="modal"
                                                    data-target="#track_order_{{ $ordered_dish->id }}">
                                                    Trace
                                                </button>
                                                {{-- <button class="invoice-btn btn-link"><i
                                                        class="far fa-file-alt"></i></button>
                                                --}}
                                                @if ($ordered_dish->status_int <= 1)
                                                    <button type="button" class="trash-btn btn-link" data-toggle="modal"
                                                    data-target="#cancel_order_{{ $ordered_dish->id }}">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                @endif
                                                @include("user.fragments.modals.track_order_item" , ["ordered_dish" =>
                                                $ordered_dish , "order" => $order , "dish" => $dish ])
                                                @include("user.fragments.modals.cancel_order_item" , ["ordered_dish" =>
                                                $ordered_dish , "order" => $order , "dish" => $dish ])
                                            </td>
                                        </tr>
                                    @empty
                                        <h2>No records found </h2>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
