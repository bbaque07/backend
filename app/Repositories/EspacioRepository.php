<?php

namespace App\Repositories;

use App\Models\Espacio;
use App\Models\Parqueadero;
use App\Repositories\Interfaces\EspacioRepositoryInterface;

class EspacioRepository implements EspacioRepositoryInterface
{
    public function getByParqueadero($parqueadero_id)
    {
        $parqueadero = Parqueadero::findOrFail($parqueadero_id);
        return $parqueadero->espacios()->get();
    }

    public function create($parqueadero_id, array $data)
    {
        $parqueadero = Parqueadero::where('id', $parqueadero_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return $parqueadero->espacios()->create([
            'codigo' => $data['codigo'],
            'estado' => $data['estado'] ?? 'disponible',
            'tipo_vehiculo' => $data['tipo_vehiculo'],
        ]);
    }

    public function update($id, array $data)
    {
        $espacio = Espacio::findOrFail($id);
        $this->authorize($espacio);
        $espacio->update($data);
        return $espacio;
    }

    public function delete($id)
    {
        $espacio = Espacio::with('parqueadero')->findOrFail($id);
        $this->authorize($espacio);
        $espacio->delete();
    }

    private function authorize(Espacio $espacio)
    {
        if ($espacio->parqueadero->user_id !== auth()->id()) {
            abort(403, 'No autorizado');
        }
    }
}
