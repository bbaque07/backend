<?php

namespace App\Http\Requests\Tarifa;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTarifaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tipo' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'unidad' => 'required|string',
        ];
    }
}
