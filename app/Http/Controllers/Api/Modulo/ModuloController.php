<?php

namespace App\Http\Controllers\Api\Modulo;

use App\Http\Controllers\Controller;
use App\Http\Requests\Modulo\GetModuloRequest;
use App\Http\Requests\Modulo\SetModuloRequest;
use App\Services\Modulo\ModuloService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ModuloController extends Controller
{
    public function __construct(private readonly ModuloService $moduloService) {}

    public function getModulos(): JsonResponse
    {
        return response()->json($this->moduloService->getModulos());
    }

    public function getModulo(GetModuloRequest $request): JsonResponse
    {
        return response()->json(
            $this->moduloService->getModulo($request->integer('modulo_id')),
        );
    }

    public function setModulo(SetModuloRequest $request): JsonResponse
    {
        $modulo = $this->moduloService->setModulo($request->validated());

        return response()->json(
            $modulo,
            $request->isMethod('put') ? Response::HTTP_OK : Response::HTTP_CREATED,
        );
    }

    public function setEliminarModulo(SetModuloRequest $request): JsonResponse
    {
        $moduloId = $request->integer('modulo_id');
        $this->moduloService->setEliminarModulo($moduloId);

        return response()->json(['modulo_id' => $moduloId]);
    }
}
