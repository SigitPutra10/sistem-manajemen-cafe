@extends('layouts.app')

@section('title', 'Struk Transaksi — CaféNusa.')
@section('header', 'Struk Pembayaran')
@section('subheader', 'Nota transaksi ' . $transaction->invoice_code)

@section('header_action')
    <div class="d-flex gap-2 no-print">
        <button type="button" onclick="window.print()" class="btn btn-cafe"><i class="bi bi-printer me-1"></i>Cetak Struk</button>
        <a href="{{ route('kasir.pos') }}" class="btn btn-outline-secondary rounded-3">Transaksi Baru</a>
        <a href="{{ route('kasir.antrean') }}" class="btn btn-outline-secondary rounded-3">Lihat Antrean</a>
    </div>
@endsection

@section('content')
<style>
    @media print {
        @page { margin: 0; }
        body * { visibility: hidden !important; }
        .struk-card, .struk-card * { visibility: visible !important; }
        .struk-card {
            position: fixed !important;
            left: 50% !important;
            top: 15mm !important;
            transform: translateX(-50%) !important;
            width: 360px !important;
            margin: 0 !important;
            box-shadow: none !important;
        }
        body {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div class="card-cafe p-4 mx-auto struk-card" style="max-width: 520px;">
    <div class="text-center border-bottom pb-3 mb-3">
        <div class="brand-logo mx-auto mb-2"><i class="bi bi-cup-hot-fill"></i></div>
        <h5 class="fw-bold text-dark mb-0">CaféNusa.</h5>
        <small class="text-muted">Smart Cafe & Business Cycle</small>
    </div>

    <div class="small mb-3">
        @foreach([
            'No. Invoice' => $transaction->invoice_code,
            'Tanggal' => $transaction->created_at->format('d/m/Y H:i'),
            'Kasir' => $transaction->user->name ?? '-',
            'Pelanggan' => $transaction->customer_name,
            'Pembayaran' => strtoupper($transaction->payment_method) . ' • ' . ucfirst($transaction->status),
        ] as $label => $value)
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">{{ $label }}</span>
                <span class="{{ $loop->first ? 'fw-semibold text-dark' : '' }}">{{ $value }}</span>
            </div>
        @endforeach
    </div>

    <table class="table table-cafe table-sm border-top border-bottom mb-3">
        <thead><tr><th>Item</th><th class="text-center">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
        <tbody>
            @foreach($transaction->details as $detail)
                <tr>
                    <td class="fw-medium text-dark">{{ $detail->menu->name ?? 'Menu dihapus' }}</td>
                    <td class="text-center">{{ $detail->quantity }}</td>
                    <td class="text-end">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="small mb-3">
        <div class="d-flex justify-content-between mb-1 fw-bold text-dark"><span>Total</span><span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between mb-1"><span class="text-muted">Bayar</span><span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between"><span class="text-muted">Kembalian</span><span class="fw-semibold text-success">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span></div>
    </div>

    <div class="text-center text-muted small border-top pt-3">Terima kasih telah berkunjung ke CaféNusa.</div>
</div>
@endsection