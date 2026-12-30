<?php

namespace App\Models\SubModulo;

use App\Models\Concerns\Auditable;
use App\Models\Modulo\Modulo;
use Database\Factories\SubModulo\SubModuloFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubModulo extends Model
{
    use Auditable, HasFactory;

    public const CREATED_AT = 'sub_modulo_created_at';

    public const UPDATED_AT = 'sub_modulo_updated_at';

    protected $table = 'tbl_sub_modulo';

    protected $primaryKey = 'sub_modulo_id';

    protected $fillable = [
        'modulo_id',
        'sub_modulo_nombre',
        'sub_modulo_descripcion',
        'sub_modulo_icon',
        'sub_modulo_ruta',
        'sub_modulo_orden',
        'sub_modulo_activo',
    ];

    protected function casts(): array
    {
        return [
            'sub_modulo_orden' => 'integer',
            'sub_modulo_activo' => 'boolean',
        ];
    }

    protected static function newFactory(): SubModuloFactory
    {
        return SubModuloFactory::new();
    }

    public function getAuditoriaSubModuloId(): ?int
    {
        return $this->sub_modulo_id;
    }

    public function getAuditoriaEtiqueta(): string
    {
        return "el submódulo {$this->sub_modulo_nombre}";
    }

    /**
     * @return BelongsTo<Modulo, $this>
     */
    public function modulo(): BelongsTo
    {
        return $this->belongsTo(Modulo::class, 'modulo_id', 'modulo_id');
    }
}
