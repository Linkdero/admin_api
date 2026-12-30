<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SetLoginRequest;
use App\Http\Responses\ApiResponse;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function setLogin(SetLoginRequest $request, AuthService $authService): JsonResponse
    {
        return response()->json($authService->setLogin($request->validated()));
    }

    public function setLogout(Request $request, AuthService $authService): JsonResponse
    {
        $authService->setLogout($request->user());

        return ApiResponse::make(null, Response::HTTP_OK, 'Sesión cerrada correctamente');
    }

    public function getSesion(Request $request, AuthService $authService): JsonResponse
    {
        return response()->json($authService->getSesion($request->user()));
    }
}
