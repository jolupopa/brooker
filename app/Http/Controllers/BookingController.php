<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Offer;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Str;

class BookingController extends Controller
{
     public function index()
    {
        $user = Auth::user();

        $bookings = Booking::with(['offer.shipment', 'offer.transporter'])
            ->when($user->role === 'cliente', fn($q) =>
                $q->whereHas('offer.shipment', fn($s) => $s->where('client_id', $user->id))
            )
            ->when($user->role === 'transportista', fn($q) =>
                $q->whereHas('offer', fn($o) => $o->where('transporter_id', $user->id))
            )
            ->latest()
            ->get();

        return Inertia::render('Bookings/Index', [
            'bookings' => $bookings
        ]);
    }

     public function store(Offer $offer)
    {
        // Solo cliente puede confirmar una oferta
        $user = Auth::user();
        if ($user->role !== 'cliente') {
            abort(403, 'Solo los clientes pueden confirmar bookings.');
        }

        // Generar código único
        $code = 'BKG-' . strtoupper(Str::random(8));

        $booking = Booking::create([
            'offer_id' => $offer->id,
            'booking_code' => $code,
            'confirmed_at' => now(),
            'status' => 'pendiente'
        ]);

        // Actualizar estados relacionados
        $offer->update(['status' => 'aceptada']);
        $offer->shipment->update(['status' => 'reservado']);

        return redirect()->route('bookings.show', $booking->id)
            ->with('success', 'Booking confirmado correctamente.');
    }

      public function show(Booking $booking)
    {
       // Asegurarse de que el usuario sea el dueño de la booking
        if ($booking->client->user_id !== Auth::id()) {
            abort(403);
        }

        // Cargar las ofertas y el transportista asociado a cada oferta
        $booking->load(['offers.transporter.user']); 

        return Inertia::render('Client/Bookings/Show', [
            'booking' => $booking,
            'offers' => $booking->offers->map(fn ($offer) => [
                'id' => $offer->id,
                'price' => $offer->price,
                'notes' => $offer->notes,
                'transporter_name' => $offer->transporter->user->name,
                'license_number' => $offer->transporter->license_number,
            ]),
        ]);
    }

     public function update(Request $request, Booking $booking)
    {
        // Solo transportista puede actualizar estados
        $user = Auth::user();
        if ($user->role !== 'transportista') {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pendiente,en_ruta,entregado,cerrado,cancelado',
            'tracking_notes' => 'nullable|string',
        ]);

        $booking->update($validated);

        return back()->with('success', 'Estado actualizado.');
    }
}

