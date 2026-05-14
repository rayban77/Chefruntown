<div class="table-responsive" id="transcation1">
    <h1 class="dash__tabs--headings">{{ $title ?? 'Transactions' }}</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Refeence</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Initiated At</th>
                <th>Completed At</th>
            </tr>
        </thead>
        <tbody>
           @foreach ($transactions as $transaction)
            <tr>
                <td>0</td>
                <td>John</td>
                <td>$300</td>
                <td>Pending...</td>
                <td>10/05/2020</td>
                <td>12/05/2020</td>
            </tr>
           @endforeach
        </tbody>
    </table>
</div>
