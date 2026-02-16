<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Pasien</th>
            <th>Asuransi</th>
            <th>Kasir</th>
            <th>Total</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transactions as $trx)
        <tr>
            <td>{{ $trx->transaction_code }}</td>
            <td>{{ $trx->patient_name }}</td>
            <td>{{ $trx->insurance?->name }}</td>
            <td>{{ $trx->cashier?->name }}</td>
            <td>{{ $trx->total_amount }}</td>
            <td>{{ $trx->payment_date }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
