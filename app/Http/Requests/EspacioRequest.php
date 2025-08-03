<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EspacioRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'codigo' => 'required|string',
            'estado' => 'in:disponible,ocupado,bloqueado',
            'tipo_vehiculo' => 'required|in:carro,moto,camion',
        ];
    }
}
