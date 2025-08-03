<?php

namespace App\Http\Controllers;

use App\Http\Requests\EspacioRequest;
use App\Services\EspacioService;
use Illuminate\Http\Request;

class EspacioController extends Controller
{
    protected $espacioService;

    public function __construct(EspacioService $espacioService)
    {
        $this->espacioService = $espacioService;
    }

    public function index($parqueadero_id)
    {
        return response()->json($this->espacioService->getByParqueadero($parqueadero_id));
    }

    public function store(EspacioRequest $request, $parqueadero_id)
    {
        return response()->json($this->espacioService->create($parqueadero_id, $request->validated()));
    }

    public function update(EspacioRequest $request, $id)
    {
        return response()->json($this->espacioService->update($id, $request->validated()));
    }

    public function destroy($id)
    {
        $this->espacioService->delete($id);
        return response()->json(['message' => 'Espacio eliminado']);
    }
}
