<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parqueadero extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'direccion',
        'descripcion',
        'capacidad_total',
        'estado',
        'user_id'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function espacios()
    {
        return $this->hasMany(Espacio::class);
    }

    public function tarifas()
    {
        return $this->hasMany(Tarifa::class);
    }
}
