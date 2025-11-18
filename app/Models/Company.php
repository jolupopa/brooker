<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['name','billing_provider','billing_config'];
    
    protected $casts = ['billing_config'=>'array'];
    
    public function users(){ 
        return $this->hasMany(User::class); 
    }
}
