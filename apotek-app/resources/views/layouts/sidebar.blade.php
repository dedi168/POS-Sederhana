<aside class="w-64 bg-slate-900 text-slate-300 flex flex-col h-screen sticky top-0 shadow-xl border-r border-slate-800">
    <!-- Logo / Brand Apotek -->
    <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <div class="bg-indigo-600 text-white p-2 rounded-xl shadow-md">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                    </path>
                </svg>
            </div>
            <span class="font-bold text-lg text-white tracking-wide">Apotek App</span>
        </a>
    </div>

    <!-- Menu Navigasi Utama -->
    <div class="flex-1 overflow-y-auto px-4 py-6 space-y-6">

        <!-- Kategori: Utama (Semua Role) -->
        <div>
            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Menu Utama</p>
            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-3 py-2.5 rounded-xl text-sm font-medium transition duration-150 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                        </path>
                    </svg>
                    Dashboard
                </a>
            </nav>
        </div>

        <!-- Kategori: Modul HRIS (KHUSUS OWNER) -->
        @if (optional(auth()->user()->employee)->role === 'Owner')
            <div x-data="{ open: {{ request()->routeIs('hris.*') ? 'true' : 'false' }} }">
                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition duration-150">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-indigo-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        <span>Modul HRIS</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <!-- Submenu Dropdown HRIS -->
                <nav x-show="open" x-transition.origin.top.duration.200ms
                    class="mt-1 space-y-1 pl-4 border-l border-slate-800 ml-4">
                    <a href="{{ route('hris.employees.index') }}"
                        class="flex items-center px-3 py-2 rounded-xl text-sm font-medium transition duration-150 {{ request()->routeIs('hris.employees*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Data Karyawan
                    </a>
                    <a href="{{ route('hris.shifts.index') }}"
                        class="flex items-center px-3 py-2 rounded-xl text-sm font-medium transition duration-150 {{ request()->routeIs('hris.shifts*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Shift Kerja
                    </a>
                    <a href="{{ route('hris.schedules.index') }}"
                        class="flex items-center px-3 py-2 rounded-xl text-sm font-medium transition duration-150 {{ request()->routeIs('hris.schedules*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Jadwal Shift
                    </a>
                    <a href="{{ route('hris.attendances.index') }}"
                        class="flex items-center px-3 py-2 rounded-xl text-sm font-medium transition duration-150 {{ request()->routeIs('hris.attendances*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Absensi
                    </a>
                    <a href="{{ route('hris.payrolls.index') }}"
                        class="flex items-center px-3 py-2 rounded-xl text-sm font-medium transition duration-150 {{ request()->routeIs('hris.payrolls*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        Penggajian (Payroll)
                    </a>
                </nav>
            </div>
        @endif

        <!-- Kategori: Modul Inventaris / Stok Obat & POS (Owner, Apoteker, Kasir) -->
        @if (in_array(optional(auth()->user()->employee)->role, ['Owner', 'Apoteker', 'Kasir', 'TTK']))
            <div x-data="{ open: {{ request()->routeIs('inventory.*') ? 'true' : 'false' }} }">
                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition duration-150">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-emerald-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span>Stok & Inventaris</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <!-- Submenu Dropdown Inventaris -->
                <nav x-show="open" x-transition.origin.top.duration.200ms
                    class="mt-1 space-y-1 pl-4 border-l border-slate-800 ml-4">

                    <!-- Data Stok Obat (Owner & Apoteker) -->
                    @if (in_array(optional(auth()->user()->employee)->role, ['Owner', 'Apoteker', 'TTK']))
                        <a href="{{ route('inventory.medicines.index') }}"
                            class="flex items-center px-3 py-2 rounded-xl text-sm font-medium transition duration-150 {{ request()->routeIs('inventory.medicines*') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Data Stok Obat
                        </a>
                    @endif

                    <!-- Kasir / POS Penjualan (Owner & Kasir) -->
                    @if (in_array(optional(auth()->user()->employee)->role, ['Owner', 'Kasir']))
                        <a href="{{ route('inventory.pos.index') }}"
                            class="flex items-center px-3 py-2 rounded-xl text-sm font-medium transition duration-150 {{ request()->routeIs('inventory.pos*') && !request()->routeIs('inventory.pos.display') ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                            Kasir (POS Penjualan)
                        </a>

                        <!-- Customer Display / Layar Kedua (Owner & Kasir) -->
                        <a href="{{ route('inventory.pos.display') }}" target="_blank"
                            class="flex items-center px-3 py-2 rounded-xl text-sm font-medium transition duration-150 text-slate-400 hover:bg-slate-800 hover:text-white">
                            Customer Display (Layar 2)
                        </a>
                    @endif

                </nav>
            </div>
        @endif

    </div>

    <!-- Profil Pengguna di Bawah Sidebar -->
    <div class="p-4 bg-slate-950 border-t border-slate-800 flex items-center justify-between">
        <div class="flex items-center space-x-3 overflow-hidden">
            <div
                class="w-9 h-9 rounded-full bg-indigo-500 text-white flex items-center justify-center font-bold text-sm">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="truncate">
                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}
                    ({{ optional(Auth::user()->employee)->role ?? 'User' }})</p>
            </div>
        </div>
        <!-- Tombol Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-slate-400 hover:text-rose-400 transition-colors p-1.5" title="Keluar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>
                </svg>
            </button>
        </form>
    </div>
</aside>
