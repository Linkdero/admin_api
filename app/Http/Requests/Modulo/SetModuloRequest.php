<?php

namespace App\Http\Requests\Modulo;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetModuloRequest extends FormRequest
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
        if ($this->isMethod('delete')) {
            return [
                'modulo_id' => ['required', 'integer', 'exists:tbl_modulo,modulo_id'],
            ];
        }

        $isUpdate = $this->isMethod('put');
        $uniqueNombre = Rule::unique('tbl_modulo', 'modulo_nombre');

        if ($isUpdate) {
            $uniqueNombre->ignore($this->integer('modulo_id'), 'modulo_id');
        }

        return [
            'modulo_id' => $isUpdate
                ? ['required', 'integer', 'exists:tbl_modulo,modulo_id']
                : ['prohibited'],
            'modulo_nombre' => ['required', 'string', 'max:255', $uniqueNombre],
            'modulo_descripcion' => ['nullable', 'string'],
            'modulo_icon' => ['required', 'string', 'max:255'],
        ];
    }
}
