<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Shipment extends Model
{
     protected $fillable = [
       'order_id',
       'origin',
       'destination',
       'cargo_type',
       'weight',
       'date_pickup',
       'vehicle_id',
       'tracking_code',
       'notes',
       'status',
       'current_location',
    ];

   public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
