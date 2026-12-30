<?php

namespace App\Http\Controllers\Api\Blog;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Services\Auditoria\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class BlogProxyController extends Controller
{
    public function handle(Request $request, string $path): Response
    {
        $url = rtrim((string) config('services.blog_api.url'), '/').'/api/'.ltrim($path, '/');
        $query = $request->getQueryString();

        if ($query) {
            $url .= '?'.$query;
        }

        $client = Http::withToken((string) $request->bearerToken())
            ->acceptJson()
            ->withHeaders(['X-Forwarded-For' => $request->ip()]);

        $body = $request->except(['_method']);
        $method = strtoupper($request->method());

        $response = match ($method) {
            'GET' => $client->get($url),
            'POST' => $client->post($url, $body),
            'PUT' => $client->put($url, $body),
            'PATCH' => $client->patch($url, $body),
            'DELETE' => $client->delete($url, $body),
            default => $client->send($method, $url, ['json' => $body]),
        };

        if ($method !== 'GET' && $response->successful()) {
            $this->registrarAuditoria($request, $path, $response->json('data'), $response->status());
        }

        return response($response->body(), $response->status(), [
            'Content-Type' => 'application/json',
            ApiResponse::HEADER => '1',
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
    private function registrarAuditoria(Request $request, string $path, ?array $data, int $status): void
    {
        $entidad = match (true) {
            str_starts_with($path, 'publicaciones') => 'tbl_blog_post',
            str_starts_with($path, 'autores') => 'tbl_blog_autor',
            default => null,
        };

        $crud = match (strtoupper($request->method())) {
            'POST' => 'CREAR',
            'PUT', 'PATCH' => 'ACTUALIZAR',
            'DELETE' => 'ELIMINAR',
            default => 'LEER',
        };

        $entidadId = $data['post_id'] ?? $data['autor_id'] ?? null;

        app(AuditoriaService::class)->setEventoPendiente([
            'auditoria_entidad' => $entidad,
            'auditoria_entidad_id' => $entidadId,
            'auditoria_sub_modulo_id' => null,
            'auditoria_crud' => $crud,
            'auditoria_descripcion' => "Acción administrativa {$crud} en {$path}",
            'auditoria_datos_antes' => null,
            'auditoria_datos_despues' => $data,
        ]);
    }
}
