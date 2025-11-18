<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'user_id',
        'contact_phone',
        'billing_address',
    ];
    
     protected static function booted()
    {
        static::addGlobalScope('role', function($q){ $q->where('role','client'); });
        static::creating(function($m){ $m->role='client'; });
    }

    // 1. RELACIÓN INVERSA (BELONGS TO): Un cliente pertenece a un (belongsTo) usuario.
    // Client -> User (N:1)
    public function user()
    {
        // Laravel usa el campo 'user_id' para encontrar el User asociado.
        return $this->belongsTo(User::class);
    }
    
    // Además, un cliente puede tener muchos Bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

   // public function orders(){ return $this->hasMany(Order::class,'client_id'); }

    // public function getPhoneAttribute(){ return $this->metadata['phone'] ?? null; }
}
