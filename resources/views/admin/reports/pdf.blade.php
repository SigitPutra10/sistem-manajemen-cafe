<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan CaféNusa</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1E293B; }
        .header { text-align: center; border-bottom: 2px solid #D97706; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { margin: 0; color: #D97706; font-size: 18px; }
        .header p { margin: 4px 0 0; color: #64748B; font-size: 11px; }
        .meta { margin-bottom: 12px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background-color: #FEF3C7; color: #92400E; font-weight: bold; text-align: left; padding: 7px; border: 1px solid #CBD5E1; }
        td { padding: 6px 7px; border: 1px solid #CBD5E1; vertical-align: top; }
        .text-right { text-align: right; }
        .total-row td { background-color: #F8FAFC; font-weight: bold; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>CAFÉNUSA. — SMART CAFE & BUSINESS CYCLE</h2>
        <p>Laporan Rekapitulasi Penjualan & Uang Masuk</p>
    </div>

    <div class="meta">
        <strong>Periode:</strong>
        {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }}
        s/d
        {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
        &nbsp;|&nbsp;
        <strong>Dicetak pada:</strong> {{ now()->format('d/m/Y H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="16%">Kode Invoice</th>
                <th width="15%">Tanggal</th>
                <th width="14%">Pelanggan</th>
                <th width="12%">Kasir</th>
                <th width="21%">Rincian Pesanan</th>
                <th width="6%">Metode</th>
                <th width="12%" class="text-right">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $i => $trx)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $trx->invoice_code }}</td>
                    <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $trx->customer_name }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
                    <td>
                        @foreach($trx->details as $d)
                            • {{ $d->menu->name ?? 'Menu' }} ({{ $d->quantity }}x)<br>
                        @endforeach
                    </td>
                    <td>{{ strtoupper($trx->payment_method) }}</td>
                    <td class="text-right">{{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="7" class="text-right">TOTAL PENDAPATAN MASUK</td>
                <td class="text-right">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>