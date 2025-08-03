<?php

namespace App\Services;

use App\Repositories\Interfaces\TarifaRepositoryInterface;

class TarifaService
{
    protected $repository;

    public function __construct(TarifaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listarPorParqueadero($parqueaderoId)
    {
        return $this->repository->getByParqueadero($parqueaderoId);
    }

    public function crearTarifa(array $data, $parqueaderoId)
    {
        $data['parqueadero_id'] = $parqueaderoId;
        $data['activo'] = true;
        return $this->repository->create($data);
    }

    public function actualizarTarifa($id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function eliminarTarifa($id)
    {
        return $this->repository->delete($id);
    }

    public function alternarEstado($id)
    {
        return $this->repository->toggleEstado($id);
    }
}
