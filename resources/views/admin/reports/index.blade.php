@extends('layouts.app')

@section('title', 'Laporan & Export Penjualan — CaféNusa.')
@section('header', 'Laporan Penjualan & Keuangan')
@section('subheader', 'Rekapitulasi transaksi kasir CaféNusa beserta unduhan dokumen PDF dan Excel.')

@section('header_action')
    <div class="d-flex flex-wrap gap-2">
        <a id="btnExportPdf" href="{{ route('admin.reports.pdf', request()->query()) }}" data-base-url="{{ route('admin.reports.pdf') }}" class="btn btn-danger fw-semibold px-3 py-2 rounded-3 shadow-sm">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
        </a>
        <a id="btnExportExcel" href="{{ route('admin.reports.excel', request()->query()) }}" data-base-url="{{ route('admin.reports.excel') }}" class="btn btn-success fw-semibold px-3 py-2 rounded-3 shadow-sm">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
        </a>
    </div>
@endsection

@section('content')
{{-- Kartu Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem;">Total Uang Masuk (Omzet)</small>
                    <h4 id="summaryTotalOmzet" class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h4>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background-color: #FEF3C7; color: #D97706;">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem;">Jumlah Transaksi</small>
                    <h4 id="summaryTotalTransaksi" class="fw-bold text-dark mt-1 mb-0">{{ $totalTransaksi }} Struk</h4>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background-color: #DCFCE7; color: #16A34A;">
                    <i class="bi bi-receipt fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem;">Rata-rata per Transaksi</small>
                    <h4 id="summaryRataRata" class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</h4>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background-color: #E0F2FE; color: #0284C7;">
                    <i class="bi bi-graph-up-arrow fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Periode & Metode Pembayaran --}}
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <form id="filterReportForm" action="{{ route('admin.reports.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="start_date" class="form-label small fw-semibold text-muted">Dari Tanggal</label>
            <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="form-control rounded-3">
        </div>
        <div class="col-md-4">
            <label for="end_date" class="form-label small fw-semibold text-muted">Sampai Tanggal</label>
            <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="form-control rounded-3">
        </div>
        <div class="col-md-3">
            <label for="payment_method" class="form-label small fw-semibold text-muted">Metode Pembayaran</label>
            <select id="payment_method" name="payment_method" class="form-select rounded-3">
                <option value="">Semua Metode</option>
                <option value="tunai" {{ request('payment_method') === 'tunai' ? 'selected' : '' }}>Tunai (Cash)</option>
                <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
            </select>
        </div>
        <div class="col-md-1">
            <button type="button" id="resetReportFilter" class="btn btn-outline-secondary rounded-3 w-100">
                Reset
            </button>
        </div>
    </form>
</div>

{{-- Tabel Rincian Transaksi --}}
<div class="card border-0 shadow-sm rounded-4 p-4">
    <h6 class="fw-bold text-dark mb-3">Rincian Transaksi Masuk</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-muted text-uppercase">
                    <th>No</th>
                    <th>Kode Invoice</th>
                    <th>Waktu</th>
                    <th>Pelanggan</th>
                    <th>Kasir</th>
                    <th>Item Pesanan</th>
                    <th>Metode</th>
                    <th class="text-end">Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $index => $trx)
                    <tr class="report-row"
                        data-date="{{ $trx->created_at->format('Y-m-d') }}"
                        data-payment="{{ strtolower($trx->payment_method) }}"
                        data-amount="{{ (float) $trx->total_amount }}">
                        <td class="row-number">{{ $index + 1 }}</td>
                        <td><span class="fw-bold" style="color: #D97706;">{{ $trx->invoice_code }}</span></td>
                        <td class="small text-muted">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                        <td class="fw-medium">{{ $trx->customer_name }}</td>
                        <td class="small">{{ $trx->user->name ?? '-' }}</td>
                        <td class="small">
                            @foreach($trx->details as $detail)
                                <span class="badge bg-light text-dark border fw-normal">
                                    {{ $detail->menu->name ?? 'Menu' }} ({{ $detail->quantity }}x)
                                </span>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $trx->payment_method === 'qris' ? 'bg-info-subtle text-info-emphasis' : 'bg-success-subtle text-success-emphasis' }}">
                                {{ strtoupper($trx->payment_method) }}
                            </span>
                        </td>
                        <td class="text-end fw-bold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            Belum ada data transaksi pada periode yang dipilih.
                        </td>
                    </tr>
                @endforelse
                @if($transactions->isNotEmpty())
                    <tr id="reportEmptyRow" class="d-none">
                        <td colspan="8" class="text-center py-4 text-muted">
                            Belum ada data transaksi pada periode yang dipilih.
                        </td>
                    </tr>
                @endif
            </tbody>
            @if($transactions->count() > 0)
                <tfoot id="reportTableFooter" class="table-light">
                    <tr>
                        <th colspan="7" class="text-end text-uppercase small">Total Keseluruhan:</th>
                        <th id="reportFooterTotal" class="text-end fs-6 fw-bold" style="color: #D97706;">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const reportForm = document.getElementById('filterReportForm');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const paymentMethodSelect = document.getElementById('payment_method');
    const resetReportBtn = document.getElementById('resetReportFilter');
    const btnExportPdf = document.getElementById('btnExportPdf');
    const btnExportExcel = document.getElementById('btnExportExcel');
    const summaryTotalOmzet = document.getElementById('summaryTotalOmzet');
    const summaryTotalTransaksi = document.getElementById('summaryTotalTransaksi');
    const summaryRataRata = document.getElementById('summaryRataRata');
    const reportTableFooter = document.getElementById('reportTableFooter');
    const reportFooterTotal = document.getElementById('reportFooterTotal');
    const reportRows = document.querySelectorAll('tr.report-row');
    const reportEmptyRow = document.getElementById('reportEmptyRow');

    if (reportForm) {
        reportForm.addEventListener('submit', (e) => e.preventDefault());
    }

    const formatRupiah = (amount) => 'Rp ' + Math.round(amount).toLocaleString('id-ID');

    function updateExportLinks(startDate, endDate, paymentMethod) {
        const params = new URLSearchParams();
        if (startDate) params.set('start_date', startDate);
        if (endDate) params.set('end_date', endDate);
        if (paymentMethod) params.set('payment_method', paymentMethod);

        const queryString = params.toString();

        if (btnExportPdf) {
            const basePdf = btnExportPdf.dataset.baseUrl;
            btnExportPdf.href = queryString ? `${basePdf}?${queryString}` : basePdf;
        }

        if (btnExportExcel) {
            const baseExcel = btnExportExcel.dataset.baseUrl;
            btnExportExcel.href = queryString ? `${baseExcel}?${queryString}` : baseExcel;
        }
    }

    function filterReports() {
        const startDate = startDateInput ? startDateInput.value : '';
        const endDate = endDateInput ? endDateInput.value : '';
        const paymentMethod = paymentMethodSelect ? paymentMethodSelect.value.toLowerCase() : '';

        let visibleCount = 0;
        let totalOmzet = 0;

        reportRows.forEach((row) => {
            const rowDate = row.dataset.date || '';
            const rowPayment = row.dataset.payment || '';
            const rowAmount = parseFloat(row.dataset.amount) || 0;

            const matchStart = !startDate || rowDate >= startDate;
            const matchEnd = !endDate || rowDate <= endDate;
            const matchPayment = !paymentMethod || rowPayment === paymentMethod;
            const match = matchStart && matchEnd && matchPayment;

            row.classList.toggle('d-none', !match);

            if (match) {
                visibleCount++;
                totalOmzet += rowAmount;

                const numberCell = row.querySelector('.row-number');
                if (numberCell) {
                    numberCell.textContent = visibleCount;
                }
            }
        });

        const rataRata = visibleCount > 0 ? totalOmzet / visibleCount : 0;

        if (summaryTotalOmzet) summaryTotalOmzet.textContent = formatRupiah(totalOmzet);
        if (summaryTotalTransaksi) summaryTotalTransaksi.textContent = `${visibleCount} Struk`;
        if (summaryRataRata) summaryRataRata.textContent = formatRupiah(rataRata);
        if (reportFooterTotal) reportFooterTotal.textContent = formatRupiah(totalOmzet);

        if (reportTableFooter) {
            reportTableFooter.classList.toggle('d-none', visibleCount === 0);
        }

        if (reportEmptyRow) {
            reportEmptyRow.classList.toggle('d-none', visibleCount > 0);
        }

        updateExportLinks(startDate, endDate, paymentMethod);
    }

    if (startDateInput) {
        startDateInput.addEventListener('input', filterReports);
        startDateInput.addEventListener('change', filterReports);
    }

    if (endDateInput) {
        endDateInput.addEventListener('input', filterReports);
        endDateInput.addEventListener('change', filterReports);
    }

    if (paymentMethodSelect) {
        paymentMethodSelect.addEventListener('change', filterReports);
    }

    if (resetReportBtn) {
        resetReportBtn.addEventListener('click', () => {
            if (startDateInput) startDateInput.value = '';
            if (endDateInput) endDateInput.value = '';
            if (paymentMethodSelect) paymentMethodSelect.value = '';
            filterReports();
        });
    }

    filterReports();
</script>
@endpush