<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with('client')
            ->where('client_id', Auth::id())
            ->latest()
            ->get();

        return Inertia::render('Shipments/Index', [
            'shipments' => $shipments
        ]);
    }

     public function create()
    {
        return Inertia::render('Shipments/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'cargo_type' => 'required|string|max:255',
            'weight' => 'required|numeric|min:0',
            'date_pickup' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $data['client_id'] = Auth::id();

        Shipment::create($data);

        return redirect()->route('shipments.index')->with('success', 'Solicitud creada correctamente.');
    }

     public function show(Shipment $shipment)
    {
        $shipment->load('offers.transporter');

        return Inertia::render('Shipments/Show', [
            'shipment' => $shipment
        ]);
    }

    public function destroy(Shipment $shipment)
    {
        $this->authorize('delete', $shipment);

        $shipment->delete();

        return redirect()->route('shipments.index')->with('success', 'Solicitud eliminada.');
    }


}
