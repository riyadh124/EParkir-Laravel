<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Parking;

class ParkingController extends Controller
{
    public function index()
    {
        $parkings = Parking::latest()->paginate(10);
        return view('admin.parkings.index', compact('parkings'));
    }
}
