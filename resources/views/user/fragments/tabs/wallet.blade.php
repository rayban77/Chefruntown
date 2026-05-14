<div class="tab-pane" id="manage-wallets">
    <div class="timeline">
        <div class="tab-content-heading">
            <h4>
                My Wallet
            </h4>
        </div>
        <div class="payments">
            <div class="payment-dt">
                <h4>Wallet Balances
                   
                    <span class="fl-r  ml-2">
                            <button type="submit" class="btn btn-sm btn-link">Withdraw Funds</button>
                    </span>
                    <span class="fl-r">
                        <button data-toggle="modal" data-target="#fund_wallet_modal" type="button" class="btn btn-sm btn-link">Fund Wallet</button>
                        @include('user.fragments.modals.fund_wallet')
                </span>
                </h4>
                <div class ="wallet-btns row">
                    <div class="col-md-4">
                        Available Balance 
                        <br>
                        {{ $wallet_balance }} 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>