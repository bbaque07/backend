<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarifa extends Model
{
    protected $fillable = ['parqueadero_id', 'tipo', 'precio', 'unidad', 'activo'];

    public function parqueadero()
    {
        return $this->belongsTo(Parqueadero::class);
    }
}
