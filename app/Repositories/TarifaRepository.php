<?php

namespace App\Repositories;

use App\Models\Tarifa;
use App\Repositories\Interfaces\TarifaRepositoryInterface;

class TarifaRepository implements TarifaRepositoryInterface
{
    public function getByParqueadero($parqueaderoId)
    {
        return Tarifa::where('parqueadero_id', $parqueaderoId)->get();
    }

    public function create(array $data)
    {
        return Tarifa::create($data);
    }

    public function update($id, array $data)
    {
        $tarifa = Tarifa::findOrFail($id);
        $tarifa->update($data);
        return $tarifa;
    }

    public function delete($id)
    {
        return Tarifa::destroy($id);
    }

    public function toggleEstado($id)
    {
        $tarifa = Tarifa::findOrFail($id);
        $tarifa->activo = !$tarifa->activo;
        $tarifa->save();
        return $tarifa;
    }

    public function find($id)
    {
        return Tarifa::findOrFail($id);
    }
}
