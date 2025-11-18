<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transporter extends Model
{
    protected $fillable = [
        'user_id',
        'license_number',
        'fleet_size',
    ];

      protected static function booted()
    {
        static::addGlobalScope('role', function($q){ $q->where('role','transporter'); });
        static::creating(function($m){ $m->role='transporter'; });
    }

    // 1. RELACIÓN INVERSA (BELONGS TO): Un transportista pertenece a un (belongsTo) usuario.
    // Transporter -> User (N:1)
    public function user()
    {
        // Laravel usa el campo 'user_id' para encontrar el User asociado.
        return $this->belongsTo(User::class);
    }

    // 2. Otras Relaciones: Un transportista tiene muchos Vehicles
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
    
    // Un transportista crea muchas Offers
    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
   
   // public function assignedOrders(){ return $this->hasMany(Order::class,'user_id'); }



    
    
    //public function getLicenseAttribute(){ return $this->metadata['license'] ?? null; }
}
