<?php
namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Import Facade PDF

class ReportController extends Controller
{
    public function salesReport(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfDay()->toDateString());

        $sales = Sale::with(['user', 'items.product'])
            ->whereBetween('created_at', ["$startDate 00:00:00", "$endDate 23:59:59"])
            ->latest()
            ->get();

        $totalPendapatan = $sales->sum('total_harga');
        $totalTransaksi = $sales->count();

        return view('reports.sales', compact('sales', 'startDate', 'endDate', 'totalPendapatan', 'totalTransaksi'));
    }

    // Method Baru: Download Laporan PDF
    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfDay()->toDateString());

        $sales = Sale::with(['user', 'items.product'])
            ->whereBetween('created_at', ["$startDate 00:00:00", "$endDate 23:59:59"])
            ->latest()
            ->get();

        $totalPendapatan = $sales->sum('total_harga');
        $totalTransaksi = $sales->count();

        // Render view khusus PDF
        $pdf = Pdf::loadView('reports.sales-pdf', compact('sales', 'startDate', 'endDate', 'totalPendapatan', 'totalTransaksi'))
                  ->setPaper('a4', 'portrait');

        // Langsung download file dengan nama dinamis sesuai tanggal
        return $pdf->download("Laporan-Penjualan-{$startDate}-sd-{$endDate}.pdf");
    }
}