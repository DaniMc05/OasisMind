<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cita extends Model
{
    protected $table = 'citas';

    protected $primaryKey = 'id_cita';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_psicologo',
        'fecha',
        'hora',
        'motivo',
        'estado',
        'fecha_creacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'fecha_creacion' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(Psicologo::class, 'id_psicologo', 'id_psicologo');
    }

    public function historial(): HasOne
    {
        return $this->hasOne(Historial::class, 'id_cita', 'id_cita');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'id_cita', 'id_cita');
    }
}
