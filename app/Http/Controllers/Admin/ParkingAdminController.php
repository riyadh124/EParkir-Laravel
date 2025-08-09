<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Parking;

class ParkingAdminController extends Controller
{
    public function index()
    {
        $parkings = Parking::latest()->paginate(10);
        return view('admin.parkings.index', compact('parkings'));
    }
}
