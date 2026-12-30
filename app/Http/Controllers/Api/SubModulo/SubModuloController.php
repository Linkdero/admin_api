<?php

namespace App\Http\Controllers\Api\SubModulo;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubModulo\GetSubModuloRequest;
use App\Http\Requests\SubModulo\GetSubModulosRequest;
use App\Http\Requests\SubModulo\SetSubModuloRequest;
use App\Services\SubModulo\SubModuloService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class SubModuloController extends Controller
{
    public function __construct(private readonly SubModuloService $subModuloService) {}

    public function getSubModulos(GetSubModulosRequest $request): JsonResponse
    {
        $moduloId = $request->filled('modulo_id') ? $request->integer('modulo_id') : null;

        return response()->json($this->subModuloService->getSubModulos($moduloId));
    }

    public function getSubModulo(GetSubModuloRequest $request): JsonResponse
    {
        return response()->json(
            $this->subModuloService->getSubModulo($request->integer('sub_modulo_id')),
        );
    }

    public function setSubModulo(SetSubModuloRequest $request): JsonResponse
    {
        $subModulo = $this->subModuloService->setSubModulo($request->validated());

        return response()->json(
            $subModulo,
            $request->isMethod('put') ? Response::HTTP_OK : Response::HTTP_CREATED,
        );
    }

    public function setEliminarSubModulo(SetSubModuloRequest $request): JsonResponse
    {
        $subModuloId = $request->integer('sub_modulo_id');
        $this->subModuloService->setEliminarSubModulo($subModuloId);

        return response()->json(['sub_modulo_id' => $subModuloId]);
    }
}
