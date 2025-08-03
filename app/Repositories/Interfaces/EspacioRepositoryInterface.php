<?php

namespace App\Repositories\Interfaces;

interface EspacioRepositoryInterface
{
    public function getByParqueadero($parqueadero_id);
    public function create($parqueadero_id, array $data);
    public function update($id, array $data);
    public function delete($id);
}
