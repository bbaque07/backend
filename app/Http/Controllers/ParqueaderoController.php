<?php

namespace App\Http\Controllers;

use App\Http\Requests\Parqueadero\StoreParqueaderoRequest;
use App\Http\Requests\Parqueadero\UpdateParqueaderoRequest;
use App\Services\ParqueaderoService;
use Illuminate\Http\Request;

class ParqueaderoController extends Controller
{
    protected $service;

    public function __construct(ParqueaderoService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $parqueaderos = $this->service->listarParqueaderosUsuario(auth()->id());
        return response()->json($parqueaderos);
    }

    public function store(StoreParqueaderoRequest $request)
    {
        $parqueadero = $this->service->crearParqueadero($request->validated(), auth()->id());
        return response()->json($parqueadero);
    }

    public function update(UpdateParqueaderoRequest $request, $id)
    {
        $parqueadero = $this->service->actualizarParqueadero(auth()->id(), $id, $request->validated());
        return response()->json($parqueadero);
    }

    public function destroy($id)
    {
        $this->service->eliminarParqueadero(auth()->id(), $id);
        return response()->json(['message' => 'Parqueadero eliminado']);
    }

    public function indexPublico(Request $request)
    {
        $parqueaderos = $this->service->listarPublicos($request->all());
        return response()->json($parqueaderos);
    }

    public function indexTodos(Request $request)
    {
        $parqueaderos = $this->service->listarTodos($request->all());
        return response()->json($parqueaderos);
    }
}
