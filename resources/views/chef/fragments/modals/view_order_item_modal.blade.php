<div class="modal fade align-left" tabindex="-1" id="view_order_item_modal_{{ $ordered_dish->id }}" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4>View Order Information</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            </div>
            <div class="modal-body normal-text">
                <div class="row">
                    <div class="col-12">
                        <p><b>Dish:</b> {{ $ordered_dish->dish->name }}</p>
                    </div>
                    <div class="col-12">
                        <p><b>Ordered By:</b> {{ $ordered_dish->user->fullname }}</p>
                    </div>
                    <div class="col-12">
                        <p><b>Order Time:</b> {{ date("Y-m-d h:i:A" , strtotime($ordered_dish->created_at)) }}</p>
                    </div>
                    <div class="col-12">
                        <p><b>Quantity:</b> {{ $ordered_dish->quantity }}</p>
                    </div>
                    <div class="col-12">
                        <p><b>Extra Client Request:</b> {{ $ordered_dish->extra ?? "None" }}</p>
                    </div>
                    <div class="col-12">
                        <p><b>Status:</b> {{ $ordered_dish->status }}</p>
                    </div>
                    <div class="col-12">
                        <p><b>Accepted At:</b>  {{ !empty($ordered_dish->start_time) ? date("Y-m-d h:i:A" , strtotime($ordered_dish->start_time)) : "N/A" }}</p>
                    </div>
                    <div class="col-12">
                        <p><b>Delivery Time:</b>  {{ !empty($ordered_dish->delivery_time) ? date("Y-m-d h:i:A" , strtotime($ordered_dish->delivery_time)) : "N/A" }}</p>
                    </div>
                   
                </div>
            </div>
        </div>
    </div>
</div>
