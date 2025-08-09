<?php
namespace App\Http\Controllers;

use App\Models\ParkingSpot;
use Illuminate\Http\Request;

class ParkingSpotController extends Controller
{
    public function index()
    {
        $spots = ParkingSpot::all();
        return view('admin.spots.index', compact('spots'));
    }

    public function create()
    {
        return view('admin.spots.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'address' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'rate_per_hour' => 'required|integer',
        ]);
    
        ParkingSpot::create($validated);
    
        return redirect()->route('spots.index')->with('success', 'Tempat parkir berhasil ditambahkan.');
    }
    

    public function edit(ParkingSpot $spot)
    {
        return view('admin.spots.edit', compact('spot'));
    }

    public function update(Request $request, ParkingSpot $spot)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'address' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'rate_per_hour' => 'required|integer',
        ]);
    
        $spot->update($validated);
    
        return redirect()->route('spots.index')->with('success', 'Data diperbarui.');
    }
    
    public function destroy(ParkingSpot $spot)
    {
        $spot->delete();
        return redirect()->route('spots.index')->with('success', 'Tempat parkir dihapus.');
    }
}
