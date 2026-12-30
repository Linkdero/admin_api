# Estándares backend — admin_api

> Citar cada norma por su ID (N1, N2, ...) al explicar cambios.

## Base

- N1. Backend 100% Laravel: solo API, sin frontend ni dependencias Node.
- N2. Stack: Laravel 13, PHP 8.6, MySQL (base compartida `erp_admin`) y Laravel Sanctum.
- N3. Respetar ACID en toda operación de base de datos: usar `DB::transaction` cuando se escriban varios registros y dejar todo confirmado o revertido; sin estados parciales.
- N4. Aplicar SOLID en todo el backend.

## Respuestas HTTP

- N5. Toda respuesta JSON usa el sobre `{status, message, data}`: `status` es el código HTTP numérico, `message` el mensaje en español y `data` la información.
- N6. El sobre es global: `WrapApiResponse` envuelve las respuestas JSON y `ApiExceptionRenderer` envuelve las excepciones. No armarlo a mano en cada endpoint; devolver datos normales (array, modelo o `response()->json($data, $status)`). Para un mensaje personalizado usar `ApiResponse::make($data, $status, $message)`.
- N7. Mensajes por defecto según el HTTP (200 «Respuesta exitosa», 201 «Recurso creado», 404 «Página no encontrada», 422 «Los datos proporcionados no son válidos», 500 «Error interno del servidor»). En errores `data` es `null`, salvo 422 que lleva `data.errors`. No exponer trazas internas.
- N8. `GET /api/health/getHealth` es el endpoint público de estado y devuelve `records_revision` para la actualización automática del frontend.

## Tablas y columnas

- N9. Todas las tablas llevan prefijo `tbl_` y nombre singular en snake_case: `tbl_persona`, `tbl_empleado`, `tbl_inventario`.
- N10. Cada columna se llama `{tabla_sin_tbl}_{campo}`: `tbl_persona.persona_primer_nombre`, `persona_primer_apellido`, `persona_descripcion`.
- N11. Clave primaria: `{tabla_sin_tbl}_id` (`genero_id`). Clave foránea: se llama igual que la PK de la tabla padre; por ejemplo `tbl_persona.genero_id` referencia a `tbl_genero.genero_id`.

## Entidades y carpetas

- N12. Cada entidad nueva incluye su estructura completa: migración, modelo, controlador, servicio, ruta/API, request, factory, semilla y pruebas.
- N13. Cada entidad vive en su carpeta con su nombre: modelos en `app/Models/{Entidad}`, servicios en `app/Services/{Entidad}`, controladores en `app/Http/Controllers/Api/{Entidad}` y requests en `app/Http/Requests/{Entidad}`; sus rutas se agrupan por entidad.
- N14. No usar DTO. Si solo se necesitan campos concretos, seleccionarlos con consultas o funciones del modelo/servicio (`select`, `get(['campo'])`, `only`).
- N15. Las funciones propias de negocio, servicios, controladores y APIs usan prefijo `get` o `set` según lo que hacen: `getEmpleados`, `setEmpleado`. Los métodos impuestos por el framework mantienen su nombre.

## APIs

- N16. Las rutas siguen `/api/{entidad}/{funcion}`, con entidad en plural y función en camelCase con `get`/`set`: `/api/empleados/getEmpleados`. El frontend las consume como `/backend/empleados/getEmpleados`.
- N17. Los endpoints devuelven datos; el sobre `{status, message, data}` lo aplica la configuración global.

## Proceso

- N18. Mantener este archivo breve: una regla concreta por línea.
- N19. Registrar aquí las reglas que indique el usuario y respetarlas en todo el proyecto.
- N20. Las tablas internas también cumplen N9–N11 (`tbl_migracion`, `tbl_personal_access_token`); sesión, caché y cola usan drivers `file`, `file` y `sync` para no crear tablas internas fuera de estándar.
- N21. En columnas FK guardar solo el ID de la relación y nombrar la columna igual que la PK de la tabla padre; no duplicar nombres ni descripciones de la tabla relacionada ni guardar padre e hijo juntos en la misma tabla.
- N22. Toda acción administrativa se audita en `tbl_auditoria` (solo inserción, sin update/delete); el módulo se obtiene desde `sub_modulo_id`.
