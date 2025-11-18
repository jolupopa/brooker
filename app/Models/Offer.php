<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
     protected $fillable = [
        'booking_id',
        'transporter_id',
        'vehicle_id',
        'price',
        'estimated_shipment_date',
        'estimated_delivery_date',
        'notes',
        'status'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }  
    
    public function transporter()
    {
        return $this->belongsTo(Transporter::class);
    }
    public function order()
    {
        return $this->hasOne(Order::class);
    } 
}
