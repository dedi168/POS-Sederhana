<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS')</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%230d6efd'><path d='M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.37 2.37 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976zm1.78 4.275a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 1 0 2.75 0V5.37a.5.5 0 0 0-.12-.325L12.27 2H3.73L1.12 5.045A.5.5 0 0 0 1 5.37v.255a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0M1.5 8.5A.5.5 0 0 1 2 9v6h1v-5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5h6V9a.5.5 0 0 1 1 0v6h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1V9a.5.5 0 0 1 .5-.5M4 15h3v-5H4zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1zm3 0h-2v3h2z'/></svg>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            overflow-x: hidden;
        }

        .sidebar {
            min-height: 100vh;
            width: 250px;
            background-color: #1e293b;
            color: #fff;
            transition: all 0.3s;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #3b82f6;
            color: #fff;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
    </style>
</head>

<body>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column p-3">
            <a href="{{ route('dashboard') }}" class="text-white text-decoration-none fs-4 fw-bold px-3 mb-4">
                <i class="bi bi-shop me-2 text-primary"></i>POS
            </a>
            <ul class="nav flex-column">
                <!-- Tombol Kasir (Selalu tampil untuk Kasir & Admin) -->
                <li class="nav-item mb-2">
                    <a href="{{ route('transactions.index') }}"
                        class="nav-link text-white {{ request()->routeIs('transactions*') ? 'active bg-success' : 'bg-primary' }}">
                        <i class="bi bi-cash-register me-2"></i> KASIR
                    </a>
                </li>

                <hr class="text-white-50 my-2">

                <!-- Menu Khusus Admin -->
                @if (auth()->user()->role === 'admin')
                    <li class="nav-item mb-2">
                        <a href="{{ route('dashboard') }}"
                            class="nav-link text-white {{ request()->routeIs('dashboard*') ? 'active bg-primary' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                @endif

                <!-- Menu Inventori & Pembelian (Pembelian bisa diakses kasir) -->
                <li class="nav-item mb-2">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" href="#menuInventori" role="button" aria-expanded="false"
                        aria-controls="menuInventori">
                        <span><i class="bi bi-box-seam me-2"></i> Inventori & Pembelian</span>
                        <i class="bi bi-chevron-down small"></i>
                    </a>

                    <div class="collapse {{ request()->routeIs('products*', 'suppliers*', 'purchases*') ? 'show' : '' }} ps-3 mt-1"
                        id="menuInventori">
                        <ul class="nav flex-column">
                            @if (auth()->user()->role === 'admin')
                                <li class="nav-item mb-1">
                                    <a href="{{ route('products.index') }}"
                                        class="nav-link text-white-50 small py-1 {{ request()->routeIs('products*') ? 'text-white fw-bold' : '' }}">
                                        <i class="bi bi-dot"></i> Data Produk
                                    </a>
                                </li>
                                <li class="nav-item mb-1">
                                    <a href="{{ route('suppliers.index') }}"
                                        class="nav-link text-white-50 small py-1 {{ request()->routeIs('suppliers*') ? 'text-white fw-bold' : '' }}">
                                        <i class="bi bi-dot"></i> Data Supplier
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item mb-1">
                                <a href="{{ route('purchases.index') }}"
                                    class="nav-link text-white-50 small py-1 {{ request()->routeIs('purchases*') ? 'text-white fw-bold' : '' }}">
                                    <i class="bi bi-dot"></i> Pembelian (Purchase)
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Menu Admin Lainnya -->
                @if (auth()->user()->role === 'admin')
                    <li class="nav-item mb-2">
                        <a href="{{ route('users.index') }}"
                            class="nav-link text-white {{ request()->routeIs('users*') ? 'active bg-primary' : '' }}">
                            <i class="bi bi-people me-2"></i> Manajemen User
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('reports.sales') }}"
                            class="nav-link text-white {{ request()->routeIs('reports*') ? 'active bg-primary' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan Penjualan
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('backups.index') }}"
                            class="nav-link text-white {{ request()->routeIs('backups*') ? 'active bg-primary' : '' }}">
                            <i class="bi bi-database-check me-2"></i> Backup Database
                        </a>
                    </li>
                @endif
            </ul>
            <hr class="text-secondary">
            <div class="px-3 small text-secondary">
                Login sebagai: <br>
                <strong class="text-white">{{ Auth::user()->name }}</strong> ({{ ucfirst(Auth::user()->role) }})
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 py-3">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h5 fw-bold text-dark">@yield('page-title', 'Dashboard')</span>
                    <div class="ms-auto">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
