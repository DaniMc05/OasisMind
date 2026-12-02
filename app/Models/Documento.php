<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    protected $table = 'documentos';

    protected $primaryKey = 'id_documento';

    public $timestamps = false;

    protected $fillable = [
        'id_historial',
        'nombre',
        'tipo',
        'ruta_archivo',
        'fecha_subida',
    ];

    protected function casts(): array
    {
        return [
            'fecha_subida' => 'datetime',
        ];
    }

    public function historial(): BelongsTo
    {
        return $this->belongsTo(Historial::class, 'id_historial', 'id_historial');
    }
}
