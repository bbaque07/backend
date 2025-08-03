<?php

namespace App\Services;

use App\Repositories\Interfaces\ParqueaderoRepositoryInterface;

class ParqueaderoService
{
    protected $repository;

    public function __construct(ParqueaderoRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listarParqueaderosUsuario($userId)
    {
        return $this->repository->getByUser($userId);
    }

    public function crearParqueadero(array $data, $userId)
    {
        $data['user_id'] = $userId;
        return $this->repository->create($data);
    }

    public function actualizarParqueadero($userId, $id, array $data)
    {
        $parqueadero = $this->repository->findByUserAndId($userId, $id);
        $parqueadero->update($data);
        return $parqueadero;
    }

    public function eliminarParqueadero($userId, $id)
    {
        $parqueadero = $this->repository->findByUserAndId($userId, $id);
        return $this->repository->delete($parqueadero);
    }

    public function listarPublicos($filters)
    {
        return $this->repository->getPublicFiltered($filters);
    }

    public function listarTodos($filters)
    {
        return $this->repository->getAllFiltered($filters);
    }
}
