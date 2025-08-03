<?php

namespace App\Http\Controllers;

use App\Http\Requests\Usuario\StoreUsuarioRequest;
use App\Http\Requests\Usuario\UpdateUsuarioRequest;
use App\Services\UsuarioService;

class UsuarioController extends Controller
{
    protected $service;

    public function __construct(UsuarioService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->listarUsuarios());
    }

    public function store(StoreUsuarioRequest $request)
    {
        $user = $this->service->crearUsuario($request->validated());
        return response()->json(['message' => 'Usuario creado', 'user' => $user]);
    }

    public function update(UpdateUsuarioRequest $request, $id)
    {
        $user = $this->service->actualizarUsuario($id, $request->validated());
        return response()->json(['message' => 'Usuario actualizado con éxito', 'user' => $user]);
    }

    public function destroy($id)
    {
        $this->service->eliminarUsuario($id);
        return response()->json(['message' => 'Usuario eliminado']);
    }
}
