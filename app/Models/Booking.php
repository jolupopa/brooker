<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'client_id',
        'booking_code',
        'pickup_location',
        'delivery_location',
        'description',
        'weight_kg',
        'required_pickup_date',
        'status',
        'tracking_notes',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
    public function order()
    {
        return $this->hasOne(Order::class);
    }
}
