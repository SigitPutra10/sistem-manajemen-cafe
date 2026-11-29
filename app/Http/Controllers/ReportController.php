<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function getFilteredTransactions(Request $request)
    {
        $query = Transaction::with(['user', 'details.menu'])
            ->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        return $query->get();
    }

    public function index(Request $request)
    {
        $transactions = Transaction::with(['user', 'details.menu'])
            ->latest()
            ->get();

        $totalOmzet = $transactions->sum('total_amount');
        $totalTransaksi = $transactions->count();
        $rataRataTransaksi = $totalTransaksi > 0 ? ($totalOmzet / $totalTransaksi) : 0;

        return view('admin.reports.index', compact(
            'transactions',
            'totalOmzet',
            'totalTransaksi',
            'rataRataTransaksi'
        ));
    }

    public function exportPdf(Request $request)
    {
        $transactions = $this->getFilteredTransactions($request);
        $totalOmzet = $transactions->sum('total_amount');

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'transactions',
            'totalOmzet',
            'startDate',
            'endDate'
        ))->setPaper('a4', 'landscape');

        $filename = 'Laporan_Penjualan_CafeNusa_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $transactions = $this->getFilteredTransactions($request);
        $totalOmzet = $transactions->sum('total_amount');
        $filename = 'Laporan_Penjualan_CafeNusa_' . now()->format('Ymd_His') . '.xls';

        return response()
            ->view('admin.reports.excel', compact('transactions', 'totalOmzet', 'request'))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'max-age=0');
    }
}