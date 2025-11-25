<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $fillable = [
        'numero_ticket',
        'total',
        'estado',
        'usuario_id'
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function detalles()
    {
        return $this->hasMany(VentaDetalle::class);
    }

    // Scope para ventas del día
    public function scopeHoy($query)
    {
        return $query->whereDate('created_at', today());
    }
}
