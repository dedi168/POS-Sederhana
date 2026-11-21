<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $bulanIni = $now->month;
        $tahunIni = $now->year;
        $jumlahHari = $now->daysInMonth;

        // 1. Ringkasan Penjualan
        $penjualanHariIni = Sale::whereDate('created_at', $now->toDateString())->sum('total_harga');
        $penjualanMingguIni = Sale::whereBetween('created_at', [$now->startOfWeek()->toDateString(), $now->endOfWeek()->toDateString()])->sum('total_harga');
        $penjualanBulanIni = Sale::whereMonth('created_at', $bulanIni)->whereYear('created_at', $tahunIni)->sum('total_harga');

        // 2. Grafik Tren Harian
        $labels = [];
        $dataPenjualan = [];
        $dataPembelian = [];

        for ($day = 1; $day <= $jumlahHari; $day++) {
            $labels[] = $day;
            $dataPenjualan[] = Sale::whereDate('created_at', "$tahunIni-$bulanIni-$day")->sum('total_harga');
            $dataPembelian[] = Purchase::whereDate('tanggal_pembelian', "$tahunIni-$bulanIni-$day")->sum('total_biaya');
        }

        $totalPembelianBulanIni = array_sum($dataPembelian);

        // 3. Notifikasi Barang Hampir Habis (Dibatasi maksimal 5 item)
        $barangHampirHabis = Product::where('stok', '<=', 5)->take(5)->get();

        // 4. Notifikasi Barang Kadaluarsa (Dibatasi maksimal 5 item)
        $ambangBatasKadaluarsa = $now->copy()->addDays(30)->toDateString();
        $barangKadaluarsa = Product::whereNotNull('tanggal_kadaluarsa')
            ->where('tanggal_kadaluarsa', '<=', $ambangBatasKadaluarsa)
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'penjualanHariIni',
            'penjualanMingguIni',
            'penjualanBulanIni',
            'totalPembelianBulanIni',
            'labels',
            'dataPenjualan',
            'dataPembelian',
            'barangHampirHabis',
            'barangKadaluarsa'
        ));
    }
    public function allNotifications(Request $request)
    {
        $type = $request->query('type'); // Menangkap jenis notifikasi (stok atau kadaluarsa)
        $now = Carbon::now();

        if ($type === 'stock') {
            $title = 'Daftar Lengkap Produk Stok Hampir Habis (≤ 5)';
            $items = Product::where('stok', '<=', 5)->paginate(10);
        } else {
            $title = 'Daftar Lengkap Produk Mendekati / Lewat Masa Kadaluarsa';
            $ambangBatasKadaluarsa = $now->copy()->addDays(30)->toDateString();
            $items = Product::whereNotNull('tanggal_kadaluarsa')
                ->where('tanggal_kadaluarsa', '<=', $ambangBatasKadaluarsa)
                ->paginate(10);
        }

        return view('dashboard-notifications', compact('items', 'title', 'type'));
    }
}