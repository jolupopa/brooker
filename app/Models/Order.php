<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'booking_id',
        'offer_id',
        'final_price',
        'status',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }


}
