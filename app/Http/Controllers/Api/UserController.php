<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function profile(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'vehicle_number' => $user->vehicles->first()->vehicle_number ?? '-', // ambil kendaraan pertama
                'role' => $user->role ?? 'user',
                'balance' => $user->balance ?? 0,
                'created_at' => $user->created_at,
            ],
        ]);
    }
}
