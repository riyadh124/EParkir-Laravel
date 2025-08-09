<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ParkingSpot;

class ParkingSpotApiController extends Controller
{
    public function nearby(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $userLat = $request->latitude;
        $userLng = $request->longitude;

        // Ambil semua tempat parkir dan hitung jarak dengan rumus Haversine
        $spots = ParkingSpot::selectRaw("
            id, name, address, latitude, longitude, rate_per_hour,
            (6371 * acos(cos(radians(?)) * cos(radians(latitude)) 
            * cos(radians(longitude) - radians(?)) 
            + sin(radians(?)) * sin(radians(latitude)))) AS distance
        ", [$userLat, $userLng, $userLat])
        ->orderBy('distance')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $spots
        ]);
    }
}
