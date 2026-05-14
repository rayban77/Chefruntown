 
  <!-- Modal -->
  <div class="modal fade" id="{{ $id ?? '' }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Dish Progress</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="trace-steps">
                <ul>
                    {{-- @dd($orderItem->stages) --}}
                    @foreach ($stages as $stage)
                        <li class="mb-5 {{ $stage["active"] ? 'active' : '' }}">
                            <div class="steps-names d-flex justify-content-between">
                                <div class="">
                                    {{ $stage["label"] }} 
                                    @if($stage["active"] == true)
                                    <br>
                                    <small>{{ date("Y-m-d h:i:a" , strtotime($stage["timestamp"])) }}</small>
                                    @endif
                                </div>
                                

                                {{-- @if (!empty(($key = $stage["key"] ?? '')) && $key == 'food_ready' && $stage["active"] == false)
                                    <form action="{{ route('chef.orders.food.ready') }}" method="post">@csrf
                                        <input type="hidden" name="order_item_id" value="{{ $orderItem->id }}"
                                            id="">
                                        <button
                                            class="dash__orders--btn dash__orders--btn-1 dash__orders--btn-view btn-success  btn-md">Mark
                                            as ready!</button>
                                    </form>
                                @endif --}}
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>