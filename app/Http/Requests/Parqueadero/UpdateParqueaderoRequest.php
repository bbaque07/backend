<?php

namespace App\Http\Requests\Parqueadero;

use Illuminate\Foundation\Http\FormRequest;

class UpdateParqueaderoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombre' => 'required|string',
            'direccion' => 'required|string',
            'descripcion' => 'nullable|string',
            'capacidad_total' => 'required|integer|min:1',
            'estado' => 'required|in:activo,inactivo,mantenimiento',
        ];
    }
}