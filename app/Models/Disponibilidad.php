<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disponibilidad extends Model
{
    protected $table = 'disponibilidad';

    protected $primaryKey = 'id_disponibilidad';

    public $timestamps = false;

    protected $fillable = [
        'id_psicologo',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'estado',
    ];

    public function psicologo(): BelongsTo
    {
        return $this->belongsTo(Psicologo::class, 'id_psicologo', 'id_psicologo');
    }
}
