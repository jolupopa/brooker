<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Vehicle extends Model
{
      use HasFactory;

    protected $fillable = [
        'transporter_id', 
        'placa',
        'marca',
        'modelo',
        'max_capacidad_kg',
        'tipo',
        'active'
        
    ];

  public function transporter()
    {
        return $this->belongsTo(Transporter::class);
    }
    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
