<?php

namespace App\Services\Modulo;

use App\Models\Modulo\Modulo;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ModuloService
{
    /**
     * @return Collection<int, Modulo>
     */
    public function getModulos(): Collection
    {
        return Modulo::query()
            ->with('subModulos')
            ->orderBy('modulo_nombre')
            ->get();
    }

    public function getModulo(int $moduloId): Modulo
    {
        return Modulo::query()
            ->with('subModulos')
            ->findOrFail($moduloId);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function setModulo(array $data): Modulo
    {
        return DB::transaction(function () use ($data): Modulo {
            $attributes = Arr::only($data, [
                'modulo_nombre',
                'modulo_descripcion',
                'modulo_icon',
            ]);

            if (! empty($data['modulo_id'])) {
                $modulo = Modulo::query()->findOrFail($data['modulo_id']);
                $modulo->update($attributes);
            } else {
                $modulo = Modulo::query()->create($attributes);
            }

            return $modulo->load('subModulos');
        });
    }

    public function setEliminarModulo(int $moduloId): void
    {
        DB::transaction(function () use ($moduloId): void {
            $modulo = Modulo::query()->findOrFail($moduloId);
            $modulo->delete();
        });
    }
}
