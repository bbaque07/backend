<?php

namespace App\Services;

use App\Repositories\Interfaces\ReservaRepositoryInterface;

class ReservaService
{
    protected $repository;

    public function __construct(ReservaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function crearReserva(array $data, $userId)
    {
        $data['user_id'] = $userId;

        if ($this->repository->haySolapamiento($data['espacio_id'], $data['fecha_inicio'], $data['fecha_fin'])) {
            return ['error' => true, 'message' => 'El espacio ya está reservado en ese horario'];
        }

        $data['precio_total'] = 10.00; // Tarifa fija por ahora

        $reserva = $this->repository->crear($data);

        return ['error' => false, 'reserva' => $reserva];
    }

    public function listarReservasDeUsuario($userId)
    {
        return $this->repository->obtenerReservasDeUsuario($userId);
    }

    public function pagarReserva($id, $userId)
    {
        $reserva = $this->repository->obtenerPorIdYUsuario($id, $userId);

        if ($reserva->estado === 'pagado') {
            return ['error' => true, 'message' => 'Reserva ya pagada'];
        }

        $reserva->estado = 'pagado';
        $this->repository->guardar($reserva);

        return ['error' => false, 'message' => 'Pago registrado'];
    }
}
