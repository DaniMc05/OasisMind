<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $authPasswordName = 'contrasena';

    protected $rememberTokenName = '';

    protected $fillable = [
        'id_rol',
        'nombres',
        'apellidos',
        'documento',
        'correo',
        'telefono',
        'contrasena',
        'fecha_nacimiento',
        'estado',
        'fecha_registro',
    ];

    protected $hidden = [
        'contrasena',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'fecha_registro' => 'datetime',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    public function psicologo(): HasOne
    {
        return $this->hasOne(Psicologo::class, 'id_usuario', 'id_usuario');
    }
}
