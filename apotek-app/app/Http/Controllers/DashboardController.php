<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $lowStockMedicines = Medicine::where('stock', '<=', 5)->get();

        $soonExpiredMedicines = Medicine::whereNotNull('expired_date')
            ->where('expired_date', '<=', Carbon::now()->addDays(60))
            ->where('expired_date', '>=', Carbon::now())
            ->get();

        return view('dashboard', compact('lowStockMedicines', 'soonExpiredMedicines'));
    }
}