<?php

namespace App\Http\Middleware;

use App\Services\Auditoria\AuditoriaService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditAdministrativeRequest
{
    public function __construct(private readonly AuditoriaService $auditoriaService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $usuario = auth('sanctum')->user();

        if (! $usuario || $this->getDebeIgnorar($request)) {
            return $response;
        }

        $eventos = $this->auditoriaService->getEventosPendientes($request);
        $this->auditoriaService->clearEventosPendientes($request);

        if ($eventos !== []) {
            $datosBase = $this->getDatosBase($request, $response, $usuario->usuario_id);

            foreach ($eventos as $evento) {
                $this->auditoriaService->setAuditoria(array_merge($datosBase, $evento));
            }

            return $response;
        }

        if ($request->isMethod('GET') && $response->isSuccessful()) {
            $ruta = $request->getPathInfo();
            $metodo = $request->method();

            if ($this->auditoriaService->getExisteLecturaReciente($usuario->usuario_id, $ruta, $metodo)) {
                return $response;
            }

            $this->auditoriaService->setAuditoria($this->getDatosLectura($request, $response, $usuario->usuario_id));
        }

        return $response;
    }

    /**
     * @return array<string, mixed>
     */
    private function getDatosBase(Request $request, Response $response, int $usuarioId): array
    {
        return [
            'auditoria_usuario_id' => $usuarioId,
            'auditoria_sub_modulo_id' => null,
            'auditoria_entidad' => null,
            'auditoria_entidad_id' => null,
            'auditoria_crud' => $this->getCrudDesdeMetodo($request->method()),
            'auditoria_descripcion' => '',
            'auditoria_datos_antes' => null,
            'auditoria_datos_despues' => null,
            'auditoria_metodo_http' => $request->method(),
            'auditoria_ruta' => '/'.ltrim($request->getPathInfo(), '/'),
            'auditoria_estado_http' => $response->getStatusCode(),
            'auditoria_ip' => $request->ip(),
            'auditoria_user_agent' => $request->userAgent(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function getDatosLectura(Request $request, Response $response, int $usuarioId): array
    {
        $rutaRelativa = ltrim($request->getPathInfo(), '/');

        $descripciones = [
            'api/modulos/getModulos' => 'Consultó el listado de módulos',
            'api/modulos/getModulo' => 'Consultó un módulo',
            'api/sub_modulos/getSubModulos' => 'Consultó el listado de submódulos',
            'api/sub_modulos/getSubModulo' => 'Consultó un submódulo',
            'api/auditorias/getAuditorias' => 'Consultó la auditoría',
        ];

        $entidades = [
            'api/modulos' => 'tbl_modulo',
            'api/sub_modulos' => 'tbl_sub_modulo',
            'api/auditorias' => 'tbl_auditoria',
        ];

        $entidad = null;
        $entidadId = null;

        foreach ($entidades as $prefijo => $tabla) {
            if (str_starts_with($rutaRelativa, $prefijo)) {
                $entidad = $tabla;
                break;
            }
        }

        if ($request->is('api/modulos/*')) {
            $entidadId = $request->integer('modulo_id') ?: null;
        }

        if ($request->is('api/sub_modulos/*')) {
            $entidadId = $request->integer('sub_modulo_id') ?: null;
        }

        $subModuloId = $request->is('api/sub_modulos/getSubModulo')
            ? ($request->integer('sub_modulo_id') ?: null)
            : null;

        return array_merge($this->getDatosBase($request, $response, $usuarioId), [
            'auditoria_sub_modulo_id' => $subModuloId,
            'auditoria_entidad' => $entidad,
            'auditoria_entidad_id' => $entidadId,
            'auditoria_crud' => 'LEER',
            'auditoria_descripcion' => $descripciones[$rutaRelativa] ?? "Consultó {$rutaRelativa}",
        ]);
    }

    private function getCrudDesdeMetodo(string $metodo): string
    {
        return match ($metodo) {
            'POST' => 'CREAR',
            'PUT', 'PATCH' => 'ACTUALIZAR',
            'DELETE' => 'ELIMINAR',
            default => 'LEER',
        };
    }

    private function getDebeIgnorar(Request $request): bool
    {
        return $request->is('api/health/*') || $request->is('api/auth/*');
    }
}
