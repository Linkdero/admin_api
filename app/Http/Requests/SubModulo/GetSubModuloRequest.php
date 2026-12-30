<?php

namespace App\Http\Requests\SubModulo;

use Illuminate\Foundation\Http\FormRequest;

class GetSubModuloRequest extends FormRequest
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
            'sub_modulo_id' => ['required', 'integer', 'exists:tbl_sub_modulo,sub_modulo_id'],
        ];
    }
}
