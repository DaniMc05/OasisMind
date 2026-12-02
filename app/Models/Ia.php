<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ia extends Model
{
    protected $table = 'ia';

    protected $primaryKey = 'id_ia';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'estado',
        'fecha_activacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_activacion' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
