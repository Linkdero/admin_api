<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * @param  array<string, mixed>  $credenciales
     * @return array{usuario: User, token: string, token_type: string}
     */
    public function setLogin(array $credenciales): array
    {
        $usuario = User::query()
            ->with('rol')
            ->where('usuario_email', $credenciales['usuario_email'])
            ->first();

        if (! $usuario || ! Hash::check($credenciales['usuario_password'], $usuario->usuario_password)) {
            throw ValidationException::withMessages([
                'usuario_email' => ['Las credenciales no coinciden.'],
            ]);
        }

        if (! $usuario->rol) {
            throw ValidationException::withMessages([
                'usuario_email' => ['El usuario no tiene un rol asignado.'],
            ]);
        }

        $token = $usuario->createToken('admin_front', [$usuario->rol->rol_nombre])->plainTextToken;

        return [
            'usuario' => $usuario,
            'token' => $token,
            'token_type' => 'Bearer',
        ];
    }

    public function setLogout(User $usuario): void
    {
        $accessToken = $usuario->currentAccessToken();

        if ($accessToken && method_exists($accessToken, 'delete')) {
            $accessToken->delete();
        }
    }

    public function getSesion(User $usuario): User
    {
        return $usuario->load('rol');
    }
}
