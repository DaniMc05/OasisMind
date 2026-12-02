<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    protected $table = 'roles';

    protected $primaryKey = 'id_rol';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    /**
     * Roles base del sistema en orden consistente.
     *
     * @var array<string, string>
     */
    public const ROLES_POR_DEFECTO = [
        'admin' => 'Administrador del sistema',
        'paciente' => 'Paciente que busca apoyo psicológico',
        'psicologo' => 'Psicólogo que ofrece servicios clínicos',
    ];

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'id_rol', 'id_rol');
    }

    /**
     * Garantiza que los roles base existan y devuelve el rol solicitado por nombre.
     */
    public static function obtenerOCrearPorNombre(string $nombre): self
    {
        foreach (self::ROLES_POR_DEFECTO as $rolNombre => $descripcion) {
            self::firstOrCreate(
                ['nombre' => $rolNombre],
                ['descripcion' => $descripcion]
            );
        }

        return self::firstOrCreate(
            ['nombre' => $nombre],
            ['descripcion' => self::ROLES_POR_DEFECTO[$nombre] ?? ucfirst($nombre)]
        );
    }
}
