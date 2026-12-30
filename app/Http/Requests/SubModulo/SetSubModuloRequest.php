<?php

namespace App\Http\Requests\SubModulo;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SetSubModuloRequest extends FormRequest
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
                'sub_modulo_id' => ['required', 'integer', 'exists:tbl_sub_modulo,sub_modulo_id'],
            ];
        }

        $isUpdate = $this->isMethod('put');
        $uniqueNombre = Rule::unique('tbl_sub_modulo', 'sub_modulo_nombre')
            ->where(fn ($query) => $query->where('modulo_id', $this->integer('modulo_id')));

        if ($isUpdate) {
            $uniqueNombre->ignore($this->integer('sub_modulo_id'), 'sub_modulo_id');
        }

        return [
            'sub_modulo_id' => $isUpdate
                ? ['required', 'integer', 'exists:tbl_sub_modulo,sub_modulo_id']
                : ['prohibited'],
            'modulo_id' => ['required', 'integer', 'exists:tbl_modulo,modulo_id'],
            'sub_modulo_nombre' => ['required', 'string', 'max:255', $uniqueNombre],
            'sub_modulo_descripcion' => ['nullable', 'string'],
            'sub_modulo_icon' => ['required', 'string', 'max:255'],
            'sub_modulo_ruta' => ['nullable', 'string', 'max:255'],
            'sub_modulo_orden' => ['nullable', 'integer', 'min:0'],
            'sub_modulo_activo' => ['nullable', 'boolean'],
        ];
    }
}
