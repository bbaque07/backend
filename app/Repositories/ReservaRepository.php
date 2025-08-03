<?php

namespace App\Repositories;

use App\Models\Reserva;
use App\Repositories\Interfaces\ReservaRepositoryInterface;

class ReservaRepository implements ReservaRepositoryInterface
{
    public function crear(array $data)
    {
        return Reserva::create($data);
    }

    public function haySolapamiento($espacioId, $fechaInicio, $fechaFin): bool
    {
        return Reserva::where('espacio_id', $espacioId)
            ->where(function ($q) use ($fechaInicio, $fechaFin) {
                $q->whereBetween('fecha_inicio', [$fechaInicio, $fechaFin])
                    ->orWhereBetween('fecha_fin', [$fechaInicio, $fechaFin]);
            })->exists();
    }

    public function obtenerReservasDeUsuario($userId)
    {
        return Reserva::with('espacio.parqueadero')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();
    }

    public function obtenerPorIdYUsuario($id, $userId)
    {
        return Reserva::where('user_id', $userId)->findOrFail($id);
    }

    public function guardar($reserva)
    {
        $reserva->save();
        return $reserva;
    }
}
