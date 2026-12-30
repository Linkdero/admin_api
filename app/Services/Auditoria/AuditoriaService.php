<?php

namespace App\Services\Auditoria;

use App\Models\Auditoria\Auditoria;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class AuditoriaService
{
    private const REQUEST_EVENTS_KEY = 'auditoria_eventos';

    /**
     * Store a pending audit event on the current request. The middleware
     * persists it once the HTTP response status is known.
     *
     * @param  array<string, mixed>  $evento
     */
    public function setEventoPendiente(array $evento): void
    {
        if (! auth('sanctum')->check()) {
            return;
        }

        $request = request();
        $eventos = $request->attributes->get(self::REQUEST_EVENTS_KEY, []);
        $eventos[] = $evento;
        $request->attributes->set(self::REQUEST_EVENTS_KEY, $eventos);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getEventosPendientes(Request $request): array
    {
        return $request->attributes->get(self::REQUEST_EVENTS_KEY, []);
    }

    public function clearEventosPendientes(Request $request): void
    {
        $request->attributes->remove(self::REQUEST_EVENTS_KEY);
    }

    /**
     * @param  array<string, mixed>  $datos
     */
    public function setAuditoria(array $datos): Auditoria
    {
        return Auditoria::query()->create([
            'auditoria_usuario_id' => $datos['auditoria_usuario_id'] ?? null,
            'auditoria_sub_modulo_id' => $datos['auditoria_sub_modulo_id'] ?? null,
            'auditoria_entidad' => $datos['auditoria_entidad'] ?? null,
            'auditoria_entidad_id' => $datos['auditoria_entidad_id'] ?? null,
            'auditoria_crud' => $datos['auditoria_crud'],
            'auditoria_descripcion' => $datos['auditoria_descripcion'],
            'auditoria_datos_antes' => $this->getDatosSeguros($datos['auditoria_datos_antes'] ?? null),
            'auditoria_datos_despues' => $this->getDatosSeguros($datos['auditoria_datos_despues'] ?? null),
            'auditoria_metodo_http' => $datos['auditoria_metodo_http'] ?? null,
            'auditoria_ruta' => $datos['auditoria_ruta'] ?? null,
            'auditoria_estado_http' => $datos['auditoria_estado_http'] ?? null,
            'auditoria_ip' => $datos['auditoria_ip'] ?? null,
            'auditoria_user_agent' => $datos['auditoria_user_agent'] ?? null,
            'auditoria_created_at' => now(),
        ]);
    }

    public function getExisteLecturaReciente(int $usuarioId, string $ruta, string $metodo, int $segundos = 60): bool
    {
        return Auditoria::query()
            ->where('auditoria_usuario_id', $usuarioId)
            ->where('auditoria_ruta', $ruta)
            ->where('auditoria_metodo_http', $metodo)
            ->where('auditoria_crud', 'LEER')
            ->where('auditoria_created_at', '>=', now()->subSeconds($segundos))
            ->exists();
    }

    /**
     * @param  array<string, mixed>  $filtros
     */
    public function getAuditorias(array $filtros = []): LengthAwarePaginator
    {
        $porPagina = max(1, min(100, (int) ($filtros['per_page'] ?? 20)));

        return Auditoria::query()
            ->with(['usuario', 'subModulo.modulo'])
            ->when(! empty($filtros['usuario_id']), fn ($query) => $query->where('auditoria_usuario_id', $filtros['usuario_id']))
            ->when(! empty($filtros['sub_modulo_id']), fn ($query) => $query->where('auditoria_sub_modulo_id', $filtros['sub_modulo_id']))
            ->when(! empty($filtros['entidad']), fn ($query) => $query->where('auditoria_entidad', $filtros['entidad']))
            ->when(! empty($filtros['crud']), fn ($query) => $query->where('auditoria_crud', $filtros['crud']))
            ->when(! empty($filtros['fecha_inicio']), fn ($query) => $query->whereDate('auditoria_created_at', '>=', $filtros['fecha_inicio']))
            ->when(! empty($filtros['fecha_fin']), fn ($query) => $query->whereDate('auditoria_created_at', '<=', $filtros['fecha_fin']))
            ->orderByDesc('auditoria_id')
            ->paginate($porPagina)
            ->withQueryString();
    }

    private function getDatosSeguros(mixed $datos): mixed
    {
        if (! is_array($datos)) {
            return $datos;
        }

        $datosSeguros = [];

        foreach ($datos as $campo => $valor) {
            if (is_string($campo) && $this->esCampoSensible($campo)) {
                continue;
            }

            $datosSeguros[$campo] = $this->getDatosSeguros($valor);
        }

        return $datosSeguros;
    }

    private function esCampoSensible(string $campo): bool
    {
        $campoNormalizado = strtolower($campo);

        foreach (['password', 'contrasena', 'token', 'secret', 'authorization', 'remember'] as $fragmento) {
            if (str_contains($campoNormalizado, $fragmento)) {
                return true;
            }
        }

        return false;
    }
}
