
<div class="modal fade align-left" tabindex="-1" id="track_order_{{ $ordered_dish->id }}" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4>View Order Information</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            </div>
            <div class="modal-body">
                <div class="trace-steps">
                    <ul>
                        {{-- @dd($ordered_dish->stages) --}}
                        @foreach ($ordered_dish->stages as $stage)
                            <li class="mb-5 {{ $stage->active ? 'active' : '' }}">
                                <div class="steps-names d-flex justify-content-between">
                                    <div class="">
                                        {{ $stage->label }} 
                                        @if($stage->active == true)
                                        <br>
                                        <small>{{ date("Y-m-d h:i:a" , strtotime($stage->timestamp)) }}</small>
                                        @endif
                                    </div>
                                    

                                    @if (!empty(($key = $stage->key ?? '')) && $key == 'food_ready' && $stage->active == false)
                                        <form action="{{ route('chef.orders.food.ready') }}" method="post">@csrf
                                            <input type="hidden" name="order_item_id" value="{{ $ordered_dish->id }}"
                                                id="">
                                            <button
                                                class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-view btn-success  btn-md">Mark
                                                as ready!</button>
                                        </form>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
