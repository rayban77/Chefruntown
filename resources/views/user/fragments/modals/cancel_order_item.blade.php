@if (!empty($ordered_dish))
<div class="modal fade" tabindex="-1" id="cancel_order_{{ $ordered_dish->id }}" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Cancel Dish Order</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            <div class="modal-body m-3">
                Are you sure you want to cancel this dish order?
                <br>
                If you do , note that your money would be returned to your wallet!
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger text-white" data-dismiss="modal">Proceed</button>
      
              </div>
        </div>
       
    </div>
</div>
@endif
