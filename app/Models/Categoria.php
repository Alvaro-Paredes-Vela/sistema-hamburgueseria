<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = ['nombre', 'color', 'visible'];

    // Relación con productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
