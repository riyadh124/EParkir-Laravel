<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BalanceTopup;
use App\Models\Parking;

class BalanceController extends Controller
{
    public function history(Request $request)
    {
        $user = $request->user();

        // Ambil top up (masuk)
        $topups = BalanceTopup::where('user_id', $user->id)
            ->select('id', 'amount', 'status', 'created_at')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'topup',
                    'amount' => $item->amount,
                    'status' => $item->status,
                    'date' => $item->created_at->toDateTimeString(),
                    'description' => 'Top Up Saldo',
                ];
            });

        // Ambil parkir (keluar)
        $parkings = Parking::where('user_id', $user->id)
            ->whereNotNull('total_payment')
            ->select('id', 'total_payment', 'check_in', 'location','payment_method')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'usage',
                    'payment_method' => $item->payment_method,
                    'amount' => -$item->total_payment,
                    'status' => 'approved',
                    'date' => $item->check_in,
                    'description' => 'Pembayaran Parkir di ' . $item->location,
                ];
            });

        // Gabungkan dan urutkan berdasarkan waktu terbaru
        $history = collect($topups)->merge($parkings)->sortByDesc('date')->values();

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }
}
