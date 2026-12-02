<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diagnostico extends Model
{
    protected $table = 'diagnosticos';

    protected $primaryKey = 'id_diagnostico';

    public $timestamps = false;

    protected $fillable = [
        'id_historial',
        'diagnostico',
        'descripcion',
        'fecha_diagnostico',
    ];

    protected function casts(): array
    {
        return [
            'fecha_diagnostico' => 'datetime',
        ];
    }

    public function historial(): BelongsTo
    {
        return $this->belongsTo(Historial::class, 'id_historial', 'id_historial');
    }
}
