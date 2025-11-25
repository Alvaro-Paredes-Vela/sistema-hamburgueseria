<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'rol',
        'activo'
    ];

    protected $hidden = ['password', 'remember_token'];

    // Esto es importante para que el remember me funcione
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    // Relaciones
    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function cierresCaja()
    {
        return $this->hasMany(CierreCaja::class);
    }
}
