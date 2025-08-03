<?php

namespace App\Repositories\Interfaces;

interface ParqueaderoRepositoryInterface
{
    public function getByUser($userId);
    public function create(array $data);
    public function findByUserAndId($userId, $id);
    public function delete($parqueadero);
    public function getPublicFiltered($filters);
    public function getAllFiltered($filters);
}
