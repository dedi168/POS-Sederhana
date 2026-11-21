@extends('layouts.app')
@section('title', 'Dashboard - POS')
@section('page-title', 'Dashboard Utama')

@section('content')
    <!-- Ringkasan Penjualan -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title text-white-50 small">Penjualan Hari Ini</h6>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($penjualanHariIni ?? 0, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title text-white-50 small">Penjualan Minggu Ini</h6>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($penjualanMingguIni ?? 0, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title text-white-50 small">Penjualan Bulan Ini</h6>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($penjualanBulanIni ?? 0, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Notifikasi / Peringatan (Stok & Kadaluarsa) -->
    <div class="row g-3 mb-4">
        <!-- Notifikasi Stok Hampir Habis -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm border-start border-warning border-4">
                <div class="card-body">
                    <h6 class="fw-bold text-warning mb-3"><i class="bi bi-exclamation-triangle-fill me-2"></i>Peringatan
                        Stok Hampir Habis (≤ 5)</h6>
                    @if ($barangHampirHabis->count() > 0)
                        <a href="{{ route('dashboard.notifications', ['type' => 'stock']) }}"
                            class="btn btn-sm btn-outline-warning py-0 px-2 small">Lihat Semua</a>
                        <div class="table-responsive" style="max-height: 180px; overflow-y: auto;">
                            <table class="table table-sm small mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th class="text-end">Sisa Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barangHampirHabis as $item)
                                        <tr>
                                            <td>{{ $item->nama_barang }}</td>
                                            <td class="text-end fw-bold text-danger">{{ $item->stok }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="small text-muted mb-0">Semua stok barang aman.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Notifikasi Barang Kadaluarsa -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm border-start border-danger border-4">
                <div class="card-body">
                    <h6 class="fw-bold text-danger mb-3"><i class="bi bi-calendar-x-fill me-2"></i>Peringatan Barang
                        Kadaluarsa (< 30 Hari / Lewat)</h6>
                            @if ($barangKadaluarsa->count() > 0)
                                <a href="{{ route('dashboard.notifications', ['type' => 'expired']) }}"
                                    class="btn btn-sm btn-outline-danger py-0 px-2 small">Lihat Semua</a>
                                <div class="table-responsive" style="max-height: 180px; overflow-y: auto;">
                                    <table class="table table-sm small mb-0">
                                        <thead>
                                            <tr>
                                                <th>Nama Barang</th>
                                                <th class="text-end">Tgl Kadaluarsa</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($barangKadaluarsa as $item)
                                                <tr>
                                                    <td>{{ $item->nama_barang }}</td>
                                                    <td class="text-end fw-bold text-danger">{{ $item->tanggal_kadaluarsa }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="small text-muted mb-0">Tidak ada produk yang mendekati masa kadaluarsa.</p>
                            @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Tren Keuangan Harian -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Grafik Tren Keuangan Harian
                ({{ Carbon\Carbon::now()->translatedFormat('F Y') }})</h6>
        </div>
        <div class="card-body">
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="financeTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Sertakan library Chart.js dari CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('financeTrendChart').getContext('2d');

            const labels = @json($labels);
            const dataPenjualan = @json($dataPenjualan);
            const dataPembelian = @json($dataPembelian);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels.map(day => 'Tgl ' + day),
                    datasets: [{
                            label: 'Penjualan (Kasir)',
                            data: dataPenjualan,
                            borderColor: 'rgb(13, 110, 253)',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        },
                        {
                            label: 'Pembelian (Restock)',
                            data: dataPembelian,
                            borderColor: 'rgb(25, 135, 84)',
                            backgroundColor: 'rgba(25, 135, 84, 0.1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    }
                }
            });
        });
    </script>
@endsection
