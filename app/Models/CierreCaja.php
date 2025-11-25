<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CierreCaja extends Model
{
    protected $table = 'cierres_caja';

    protected $fillable = [
        'fecha',
        'monto_apertura',
        'ventas_del_dia',
        'monto_contado',
        'diferencia',
        'observaciones',
        'observaciones',
        'usuario_id',
        'realizado_en'
    ];

    protected $dates = ['fecha', 'realizado_en'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
