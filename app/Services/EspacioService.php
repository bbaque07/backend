<?php

namespace App\Services;

use App\Repositories\Interfaces\EspacioRepositoryInterface;

class EspacioService
{
    protected $espacioRepository;

    public function __construct(EspacioRepositoryInterface $espacioRepository)
    {
        $this->espacioRepository = $espacioRepository;
    }

    public function getByParqueadero($parqueadero_id)
    {
        return $this->espacioRepository->getByParqueadero($parqueadero_id);
    }

    public function create($parqueadero_id, array $data)
    {
        return $this->espacioRepository->create($parqueadero_id, $data);
    }

    public function update($id, array $data)
    {
        return $this->espacioRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->espacioRepository->delete($id);
    }
}
