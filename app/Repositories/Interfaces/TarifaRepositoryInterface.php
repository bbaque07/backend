<?php

namespace App\Repositories\Interfaces;

interface TarifaRepositoryInterface
{
    public function getByParqueadero($parqueaderoId);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function toggleEstado($id);
    public function find($id);
}
