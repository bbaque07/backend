<?php

namespace App\Http\Controllers;

use App\Http\Requests\Reserva\StoreReservaRequest;
use App\Services\ReservaService;

class ReservaController extends Controller
{
    protected $service;

    public function __construct(ReservaService $service)
    {
        $this->service = $service;
    }

    public function store(StoreReservaRequest $request)
    {
        $resultado = $this->service->crearReserva($request->validated(), auth()->id());

        if ($resultado['error']) {
            return response()->json(['message' => $resultado['message']], 400);
        }

        return response()->json([
            'message' => 'Reserva creada',
            'reserva' => $resultado['reserva']
        ], 201);
    }

    public function indexUsuario()
    {
        $reservas = $this->service->listarReservasDeUsuario(auth()->id());
        return response()->json($reservas);
    }

    public function pagar($id)
    {
        $resultado = $this->service->pagarReserva($id, auth()->id());

        if ($resultado['error']) {
            return response()->json(['message' => $resultado['message']], 400);
        }

        return response()->json(['message' => $resultado['message']]);
    }
}
