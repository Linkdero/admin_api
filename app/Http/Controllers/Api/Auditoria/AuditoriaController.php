<?php

namespace App\Http\Controllers\Api\Auditoria;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auditoria\GetAuditoriasRequest;
use App\Services\Auditoria\AuditoriaService;
use Illuminate\Http\JsonResponse;

class AuditoriaController extends Controller
{
    public function getAuditorias(GetAuditoriasRequest $request, AuditoriaService $auditoriaService): JsonResponse
    {
        return response()->json($auditoriaService->getAuditorias($request->validated()));
    }
}
