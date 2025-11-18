<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VehicleController extends Controller
{
     public function index()
    {
        $vehicles = Vehicle::where('user_id', Auth::id())->get();

        return Inertia::render('Vehicles/Index', [
            'vehicles' => $vehicles
        ]);
    }

    public function create()
    {
        return Inertia::render('Vehicles/Create');
    }

     public function store(Request $request)
    {
        $data = $request->validate([
            'plate_number' => 'required|string|max:10|unique:vehicles,plate_number',
            'vehicle_type' => 'required|string|max:100',
            'capacity_tons' => 'required|numeric|min:0',
            'brand' => 'nullable|string',
            'model' => 'nullable|string',
            'year' => 'nullable|integer|min:1990|max:' . date('Y'),
        ]);

        $data['user_id'] = Auth::id();

        Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehículo registrado correctamente.');
    }

     public function destroy(Vehicle $vehicle)
    {
        $this->authorize('delete', $vehicle);

        $vehicle->delete();

        return back()->with('success', 'Vehículo eliminado.');
    }
}
