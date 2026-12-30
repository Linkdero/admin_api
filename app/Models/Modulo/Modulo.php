<?php

namespace App\Models\Modulo;

use App\Models\Concerns\Auditable;
use App\Models\SubModulo\SubModulo;
use Database\Factories\Modulo\ModuloFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Modulo extends Model
{
    use Auditable, HasFactory;

    public const CREATED_AT = 'modulo_created_at';

    public const UPDATED_AT = 'modulo_updated_at';

    protected $table = 'tbl_modulo';

    protected $primaryKey = 'modulo_id';

    protected $fillable = [
        'modulo_nombre',
        'modulo_descripcion',
        'modulo_icon',
    ];

    protected static function newFactory(): ModuloFactory
    {
        return ModuloFactory::new();
    }

    public function getAuditoriaSubModuloId(): ?int
    {
        return null;
    }

    public function getAuditoriaEtiqueta(): string
    {
        return "el módulo {$this->modulo_nombre}";
    }

    /**
     * @return HasMany<SubModulo, $this>
     */
    public function subModulos(): HasMany
    {
        return $this->hasMany(SubModulo::class, 'modulo_id', 'modulo_id')
            ->orderBy('sub_modulo_orden')
            ->orderBy('sub_modulo_nombre');
    }
}
