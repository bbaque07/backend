<?php

namespace App\Repositories\Interfaces;

interface ReservaRepositoryInterface
{
    public function crear(array $data);
    public function haySolapamiento($espacioId, $fechaInicio, $fechaFin): bool;
    public function obtenerReservasDeUsuario($userId);
    public function obtenerPorIdYUsuario($id, $userId);
    public function guardar($reserva);
}
