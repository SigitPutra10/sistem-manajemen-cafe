@extends('layouts.app')

@section('title', 'Antrean Pesanan — CaféNusa.')
@section('header', 'Antrean Pesanan')
@section('subheader', 'Daftar pesanan aktif berstatus diproses untuk segera diselesaikan.')

@section('header_action')
    <a href="{{ route('kasir.pos') }}" class="btn btn-cafe"><i class="bi bi-plus-lg me-1"></i>Transaksi Baru</a>
@endsection

@section('content')
<div class="card-cafe p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold text-dark mb-0">Pesanan Sedang Diproses</h6>
        <span class="badge rounded-pill px-3 py-2" style="background: #FEF3C7; color: #92400E;">{{ $transactions->count() }} Antrean Aktif</span>
    </div>

    <div class="table-responsive">
        <table class="table table-cafe table-hover align-middle mb-0">
            <thead>
                <tr><th>No</th><th>Invoice</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Metode</th><th>Waktu</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td class="text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-semibold"><a href="{{ route('kasir.struk', $trx->id) }}" class="text-decoration-none text-dark">{{ $trx->invoice_code }}</a></td>
                        <td>{{ $trx->customer_name }}</td>
                        <td class="small">
                            @foreach($trx->details as $detail)
                                <div>{{ $detail->menu->name ?? 'Menu' }} <span class="text-muted">x{{ $detail->quantity }}</span></div>
                            @endforeach
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ strtoupper($trx->payment_method) }}</span></td>
                        <td class="text-muted small">{{ $trx->created_at->format('H:i') }}</td>
                        <td class="text-end">
                            <form action="{{ route('kasir.selesai', $trx->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-cafe btn-sm"><i class="bi bi-check2-circle me-1"></i>Selesai</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-check2-all fs-1 d-block mb-2 text-success"></i>Tidak ada antrean pesanan yang sedang diproses.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection