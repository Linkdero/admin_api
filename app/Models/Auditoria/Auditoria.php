<?php

namespace App\Models\Auditoria;

use App\Models\SubModulo\SubModulo;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Auditoria extends Model
{
    public $timestamps = false;

    protected $table = 'tbl_auditoria';

    protected $primaryKey = 'auditoria_id';

    protected $fillable = [
        'auditoria_usuario_id',
        'auditoria_sub_modulo_id',
        'auditoria_entidad',
        'auditoria_entidad_id',
        'auditoria_crud',
        'auditoria_descripcion',
        'auditoria_datos_antes',
        'auditoria_datos_despues',
        'auditoria_metodo_http',
        'auditoria_ruta',
        'auditoria_estado_http',
        'auditoria_ip',
        'auditoria_user_agent',
        'auditoria_created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'auditoria_datos_antes' => 'array',
            'auditoria_datos_despues' => 'array',
            'auditoria_created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auditoria_usuario_id', 'usuario_id');
    }

    /**
     * @return BelongsTo<SubModulo, $this>
     */
    public function subModulo(): BelongsTo
    {
        return $this->belongsTo(SubModulo::class, 'auditoria_sub_modulo_id', 'sub_modulo_id');
    }
}
