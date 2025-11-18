<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'company_id',
        'verified',
        'metadata',
        'active'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
            'metadata'=>'array'
        ];
    }

      // 👇 Helpers de rol
    public function isClient()
    {
        return $this->role === 'client';
    }

    public function isTransporter()
    {
        return $this->role === 'transporter';
    }

    public function isAdmin()
    {
        return $this->role === 'administrator';
    }

    public function client(){ 
        return $this->hasOne(Client::class,'user_id');
    }

    public function transporter(){ 
        return $this->hasOne(Transporter::class,'user_id'); 
    }

    public function vehicles(){ 
        return $this->hasMany(Vehicle::class,'user_id'); 
    }

    public function company(){ 
        return $this->belongsTo(Company::class); 
    }


    public function scopeOfType($q,$role){ 
        return $q->where('role',$role); 
    }

    // 1. RELACIÓN DE PERFIL CLIENTE: Un usuario PUEDE tener un (hasOne) perfil de cliente.
    // User -> Client (1:1)
    public function clientProfile()
    {
        // Laravel buscará un Client donde client.user_id = user.id
        return $this->hasOne(Client::class);
    }

    // 2. RELACIÓN DE PERFIL TRANSPORTISTA: Un usuario PUEDE tener un (hasOne) perfil de transportista.
    // User -> Transporter (1:1)
    public function transporterProfile()
    {
        // Laravel buscará un Transporter donde transporter.user_id = user.id
        return $this->hasOne(Transporter::class);
    }
}
