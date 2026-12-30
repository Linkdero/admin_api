<?php

namespace App\Services\SubModulo;

use App\Models\SubModulo\SubModulo;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SubModuloService
{
    /**
     * @return Collection<int, SubModulo>
     */
    public function getSubModulos(?int $moduloId = null): Collection
    {
        return SubModulo::query()
            ->when($moduloId, fn ($query) => $query->where('sub_modulo_modulo_id', $moduloId))
            ->orderBy('sub_modulo_nombre')
            ->get();
    }

    public function getSubModulo(int $subModuloId): SubModulo
    {
        return SubModulo::query()->findOrFail($subModuloId);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function setSubModulo(array $data): SubModulo
    {
        return DB::transaction(function () use ($data): SubModulo {
            $attributes = Arr::only($data, [
                'sub_modulo_modulo_id',
                'sub_modulo_nombre',
                'sub_modulo_descripcion',
                'sub_modulo_icon',
            ]);

            if (! empty($data['sub_modulo_id'])) {
                $subModulo = SubModulo::query()->findOrFail($data['sub_modulo_id']);
                $subModulo->update($attributes);
            } else {
                $subModulo = SubModulo::query()->create($attributes);
            }

            return $subModulo->load('modulo');
        });
    }

    public function setEliminarSubModulo(int $subModuloId): void
    {
        DB::transaction(function () use ($subModuloId): void {
            $subModulo = SubModulo::query()->findOrFail($subModuloId);
            $subModulo->delete();
        });
    }
}
