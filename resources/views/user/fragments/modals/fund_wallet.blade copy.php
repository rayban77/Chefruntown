<div class="modal fade" tabindex="-1" id="fund_wallet_modal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Fund Wallet</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('user.wallet.fund') }}" method="post">
                @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
								<div class="checkbox-title">Pay With?</div>
								<div class="filter-radio">
                                    <div class="mb-2">
                                        <input type="radio" id="c3" name="payment_method" value="Stripe" required>
                                        <label for="c3">Stripe</label>
                                    </div>
                                    <div class="mb-2">
                                        <input type="radio" id="c4" name="payment_method" value="Paystack" disabled required>
                                        <label for="c4">Paystack</label>
                                    </div>
                                    <div class="mb-2">
                                        <input type="radio" id="c5" name="payment_method" value="Paypal" disabled required>
                                        <label for="c5">PayPal</label>
                                    </div>
										
								</div>
							</div>
                        </div>
                        <div class="col-md-8">
                       
                            <div class="form-group">
                                <input type="number" class="video-form" name="amount" value="" required placeholder="Enter amount. e.g '300'">
                            </div>
    
                            <div class="form-group">
                                <input type="number" class="video-form" name="card_number" id="creditCardInput" value="" required placeholder="Card Number">
                            </div>
    
                            <div class="form-row">
                                <div class="col-3">
                                    <input type="number" class="video-form" name="card_cvv" maxlength="3" minlength="3" value="" placeholder="CVV" required>
                                </div>
                                <div class="col-4">
                                    <select type="text" class="video-form" name="card_year" required>
                                        <option value="" disabled selected>Year</option>
                                        @for ($i = 2020; $i <= 2030; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-5">
                                    <select type="text" class="video-form" name="card_month" required>
                                        <option value="" disabled selected>Month</option>
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                       

                        <div class="form-group col-12 text-center mt-4">
                            <button type="submit" class="btn btn-link btn-sm">Proceed</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
