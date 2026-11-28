<table border="1">
    <thead>
        <tr>
            <th colspan="8" style="font-size: 14px; font-weight: bold; background-color: #FEF3C7;">
                LAPORAN PENJUALAN CAFÉNUSA.
            </th>
        </tr>
        <tr>
            <th>No</th>
            <th>Kode Invoice</th>
            <th>Waktu Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Kasir</th>
            <th>Rincian Item</th>
            <th>Metode Pembayaran</th>
            <th>Total Bayar (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $i => $trx)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $trx->invoice_code }}</td>
                <td>{{ $trx->created_at->format('Y-m-d H:i:s') }}</td>
                <td>{{ $trx->customer_name }}</td>
                <td>{{ $trx->user->name ?? '-' }}</td>
                <td>
                    @foreach($trx->details as $d)
                        {{ ($d->menu->name ?? 'Menu') . ' (' . $d->quantity . 'x)' }}{{ !$loop->last ? ', ' : '' }}
                    @endforeach
                </td>
                <td>{{ strtoupper($trx->payment_method) }}</td>
                <td>{{ $trx->total_amount }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="7" style="font-weight: bold; text-align: right;">TOTAL PENDAPATAN</td>
            <td style="font-weight: bold;">{{ $totalOmzet }}</td>
        </tr>
    </tbody>
</table>