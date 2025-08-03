<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tarifa\StoreTarifaRequest;
use App\Http\Requests\Tarifa\UpdateTarifaRequest;
use App\Services\TarifaService;

class TarifaController extends Controller
{
    protected $service;

    public function __construct(TarifaService $service)
    {
        $this->service = $service;
    }

    public function index($parqueaderoId)
    {
        return response()->json($this->service->listarPorParqueadero($parqueaderoId));
    }

    public function store(StoreTarifaRequest $request, $parqueaderoId)
    {
        $tarifa = $this->service->crearTarifa($request->validated(), $parqueaderoId);
        return response()->json($tarifa, 201);
    }

    public function update(UpdateTarifaRequest $request, $id)
    {
        $tarifa = $this->service->actualizarTarifa($id, $request->validated());
        return response()->json($tarifa);
    }

    public function destroy($id)
    {
        $this->service->eliminarTarifa($id);
        return response()->json(['message' => 'Tarifa eliminada']);
    }

    public function toggleEstado($id)
    {
        $tarifa = $this->service->alternarEstado($id);
        return response()->json(['activo' => $tarifa->activo]);
    }
}
