<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Parking;
use App\Models\ParkingSpot;
use Carbon\Carbon;

class ParkingController extends Controller
{
    public function index()
    {
        return Parking::latest()->get();
    }

    public function show($ticket_id)
    {
        return Parking::where('ticket_id', $ticket_id)->firstOrFail();
    }

    public function checkin(Request $request)
    {
        $request->validate([
            'spot_id' => 'required|exists:parking_spots,id',
            'vehicle_number' => 'nullable|string|max:20',
        ]);
    
        $user = $request->user();
    
        // Cek apakah sudah check-in dan belum check-out
        $ongoing = Parking::where('user_id', $user->id)
            ->where('status', 'in')
            ->first();
    
        if ($ongoing) {
            return response()->json([
                'message' => 'Anda masih memiliki parkir yang aktif.',
            ], 422);
        }
    
        $spot = ParkingSpot::findOrFail($request->spot_id);
    
        $ticketId = 'PKR-' . strtoupper(uniqid());
    
        $parking = Parking::create([
            'user_id' => $user->id,
            'ticket_id' => $ticketId,
            'vehicle_number' => $user->vehicles->first()->vehicle_number ?? '-', // ambil kendaraan pertama
            'zone' => $spot->zone ?? '-',
            'location' => $spot->name,
            'check_in' => now(),
            'status' => 'in',
        ]);
    
        return response()->json([
            'message' => 'Check-in berhasil.',
            'data' => $parking,
        ]);
    }

    public function activeParking(Request $request)
    {
        $user = $request->user();

        $parking = Parking::where('user_id', $user->id)
            ->where('status', 'in')
            ->latest()
            ->first();

        if (!$parking) {
            return response()->json([
                'message' => 'Tidak ada parkir aktif',
                'data' => null
            ], 200);
        }

        $checkIn = Carbon::parse($parking->check_in);
        $now = Carbon::now();
        $durationHours = $checkIn->diffInHours($now);
        if ($durationHours == 0) {
            $durationHours = 1; // minimal 1 jam
        }

        // Misal tarif per jam 3.000
        $tarifPerJam = 3000;
        $total = $tarifPerJam * $durationHours;

        return response()->json([
            'data' => [
                'ticket_id' => $parking->ticket_id,
                'location' => $parking->location,
                'zone' => $parking->zone,
                'check_in' => $parking->check_in,
                'now' => $now->toDateTimeString(),
                'duration_hours' => $durationHours,
                'total_payment' => $total
            ]
        ]);
    }

    public function adminCheckout(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|string',
            'payment_type' => 'required|in:balance,cash'
        ]);
    
        $parking = Parking::where('ticket_id', $request->ticket_id)
            ->where('status', 'in')
            ->first();
    
        if (!$parking) {
            return response()->json(['message' => 'Parkir tidak ditemukan atau sudah selesai'], 404);
        }
    
        $user = $parking->user;
    
        // Hitung durasi dan total
        $checkIn = Carbon::parse($parking->check_in);
        $now = Carbon::now();
        $hours = max(1, $checkIn->diffInHours($now));
        $total = $hours * 3000;
    
        if ($request->payment_type === 'balance') {
            if ($user->balance < $total) {
                return response()->json([
                    'message' => 'Saldo tidak cukup',
                    'allow_cash' => true,
                    'total_payment' => $total
                ], 422);
            }
    
            // Checkout pakai saldo
            $user->decrement('balance', $total);
        }
    
        // Update status parkir
        $parking->update([
            'check_out' => $now,
            'total_payment' => $total,
            'status' => 'out',
            'payment_method' => $request->payment_type // <- 'balance' atau 'cash'
        ]);
        
    
        return response()->json([
            'message' => 'Checkout berhasil',
            'payment_method' => $request->payment_type,
            'total_paid' => $total
        ]);
    }    
}