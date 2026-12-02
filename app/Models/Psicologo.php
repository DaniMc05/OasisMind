<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Psicologo extends Model
{
    protected $table = 'psicologos';

    protected $primaryKey = 'id_psicologo';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'tarjeta_profesional',
        'experiencia',
        'estado',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function especialidades(): BelongsToMany
    {
        return $this->belongsToMany(
            Especialidad::class,
            'psicologo_especialidad',
            'id_psicologo',
            'id_especialidad'
        );
    }

    public function disponibilidades(): HasMany
    {
        return $this->hasMany(Disponibilidad::class, 'id_psicologo', 'id_psicologo');
    }
}
