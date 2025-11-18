<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;    

class OfferController extends Controller
{
     public function index()
    {
        // Transportista ve sus ofertas
        $offers = Offer::with(['shipment', 'vehicle'])
            ->where('transporter_id', Auth::id())
            ->latest()
            ->get();

        return Inertia::render('Offers/Index', [
            'offers' => $offers
        ]);
    }

      public function store(Request $request)
    {
        $data = $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'price' => 'required|numeric|min:0',
            'estimated_delivery_date' => 'required|date',
        ]);

        $data['transporter_id'] = Auth::id();

        // Evitar ofertas duplicadas por transportista en el mismo shipment
        $exists = Offer::where('shipment_id', $data['shipment_id'])
            ->where('transporter_id', Auth::id())
            ->exists();

        if ($exists) {
            return back()->with('error', 'Ya realizaste una oferta para esta solicitud.');
        }

        Offer::create($data);

        return back()->with('success', 'Oferta registrada correctamente.');
    }

     public function show(Offer $offer)
    {
        $offer->load(['shipment.client', 'vehicle']);
        return Inertia::render('Offers/Show', [
            'offer' => $offer
        ]);
    }


}
