<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Parking;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $totalParkirHariIni = Parking::whereDate('check_in', $today)->count();

        $pendapatanHariIni = Parking::whereDate('check_in', $today)
            ->whereNotNull('total_payment')
            ->sum('total_payment');

        $aktifSekarang = Parking::where('status', 'in')->count();

        $recentLogs = Parking::with('user')
            ->latest('check_in')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalParkirHariIni',
            'pendapatanHariIni',
            'aktifSekarang',
            'recentLogs'
        ));
    }
}
