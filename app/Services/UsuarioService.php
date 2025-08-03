<?php

namespace App\Services;

use App\Repositories\Interfaces\UsuarioRepositoryInterface;

class UsuarioService
{
    protected $repository;

    public function __construct(UsuarioRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listarUsuarios()
    {
        return $this->repository->all();
    }

    public function crearUsuario(array $data)
    {
        $data['password'] = bcrypt($data['password']);
        return $this->repository->create($data);
    }

    public function actualizarUsuario($id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function eliminarUsuario($id)
    {
        return $this->repository->delete($id);
    }
}
