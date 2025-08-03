<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Espacio extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo', 
        'estado', 
        'tipo_vehiculo',
        'parqueadero_id'
    ];

    public function parqueadero()
    {
        return $this->belongsTo(Parqueadero::class);
    }

    public function reservas()
{
    return $this->hasMany(Reserva::class);
}

}
