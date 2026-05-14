<div class="tab-pane" id="order-history">
    <div class="timeline">
        <div class="tab-content-heading">
            <h4>Order History</h4>
        </div>
        <div class="my-orders">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="my-checkout">
                        <div class="table-responsive">
                            <table class="table  table-bordered">
                                <thead>
                                    <tr>
                                        <td class="td-heading">Order Reference No.</td>
                                        <td class="td-heading">Payment Method</td>
                                        <td class="td-heading">Payment Amount</td>
                                        <td class="td-heading">Order Status</td>
                                        <td class="td-heading">Action</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($order_history as $history)
                                        <tr>
                                            <td>
                                                {{ $history->reference_no }}
                                            </td>
                                            <td class="td-content">{{ $history->payment->method }}</td>
                                            <td class="td-content">{{ format_money($history->payment->amount ) }}</td>
                                            <td>
                                                @if ( $history->status  == 0)
                                                    <button class="trace-btn btn-link">Pending</button>
                                                @else
                                                    <button class="trace-btn btn-link">Delivered</button>
                                                @endif
                                            </td>
                                            <td><button class="invoice-btn btn-link"><i class="far fa-file-alt"></i></button>
                                                <button class="trash-btn btn-link"><i class="far fa-trash-alt"></i></button>
                                            </td>
                                        </tr>
                                        @empty
                                        <h2>No records found </h2>
                                    @endforelse
                                    {{ $order_history->links() }}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
