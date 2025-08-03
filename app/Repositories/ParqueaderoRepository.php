<?php

namespace App\Repositories;

use App\Models\Parqueadero;
use App\Repositories\Interfaces\ParqueaderoRepositoryInterface;

class ParqueaderoRepository implements ParqueaderoRepositoryInterface
{
    public function getByUser($userId)
    {
        return Parqueadero::where('user_id', $userId)->get();
    }

    public function create(array $data)
    {
        return Parqueadero::create($data);
    }

    public function findByUserAndId($userId, $id)
    {
        return Parqueadero::where('user_id', $userId)->findOrFail($id);
    }

    public function delete($parqueadero)
    {
        return $parqueadero->delete();
    }

    public function getPublicFiltered($filters)
    {
        $query = Parqueadero::with('tarifas');

        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        if (!empty($filters['ubicacion'])) {
            $query->where('direccion', 'LIKE', '%' . $filters['ubicacion'] . '%');
        }

        if (!empty($filters['precio_max'])) {
            $query->whereHas('tarifas', function ($q) use ($filters) {
                $q->where('precio', '<=', $filters['precio_max']);
            });
        }

        return $query->get();
    }

    public function getAllFiltered($filters)
    {
        $query = Parqueadero::with('tarifas');

        if (!empty($filters['ubicacion'])) {
            $query->where('direccion', 'LIKE', '%' . $filters['ubicacion'] . '%');
        }

        if (!empty($filters['precio_max'])) {
            $query->whereHas('tarifas', function ($q) use ($filters) {
                $q->where('precio', '<=', $filters['precio_max']);
            });
        }

        return $query->get();
    }
}
