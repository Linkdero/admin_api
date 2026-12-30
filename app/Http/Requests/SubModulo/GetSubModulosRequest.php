<?php

namespace App\Http\Requests\SubModulo;

use Illuminate\Foundation\Http\FormRequest;

class GetSubModulosRequest extends FormRequest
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
            'modulo_id' => ['nullable', 'integer', 'exists:tbl_modulo,modulo_id'],
        ];
    }
}
