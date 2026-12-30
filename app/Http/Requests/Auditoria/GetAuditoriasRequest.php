<?php

namespace App\Http\Requests\Auditoria;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetAuditoriasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'usuario_id' => ['nullable', 'integer', 'exists:tbl_usuario,usuario_id'],
            'sub_modulo_id' => ['nullable', 'integer', 'exists:tbl_sub_modulo,sub_modulo_id'],
            'entidad' => ['nullable', 'string', 'max:100'],
            'crud' => ['nullable', 'string', Rule::in(['CREAR', 'LEER', 'ACTUALIZAR', 'ELIMINAR'])],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
