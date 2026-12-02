<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Especialidad extends Model
{
    protected $table = 'especialidades';

    protected $primaryKey = 'id_especialidad';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function psicologos(): BelongsToMany
    {
        return $this->belongsToMany(
            Psicologo::class,
            'psicologo_especialidad',
            'id_especialidad',
            'id_psicologo'
        );
    }
}
