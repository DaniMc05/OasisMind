<?php

namespace App\Http\Controllers;

use App\Models\Especialidad;
use App\Models\Psicologo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const FRANJAS_HORARIAS = [
        'manana' => ['06:00:00', '11:59:59'],
        'tarde' => ['12:00:00', '16:59:59'],
        'noche' => ['17:00:00', '22:00:00'],
    ];

    public function index(Request $request): View
    {
        $especialidades = Schema::hasTable('especialidades')
            ? Especialidad::orderBy('nombre')->get()
            : collect();

        $filtros = [
            'id_especialidad' => $request->query('id_especialidad', ''),
            'dia_semana' => $request->query('dia_semana', ''),
            'franja_horaria' => $request->query('franja_horaria', ''),
        ];

        $busquedaRealizada = $request->hasAny(['id_especialidad', 'dia_semana', 'franja_horaria', 'buscar']);
        $psicologos = collect();

        if ($busquedaRealizada && Schema::hasTable('psicologos')) {
            $query = Psicologo::with(['usuario', 'especialidades', 'disponibilidades'])
                ->where('estado', 'activo')
                ->whereHas('usuario', fn ($q) => $q->where('estado', 'activo'));

            if ($filtros['id_especialidad'] !== '' && $filtros['id_especialidad'] !== null) {
                $idEspecialidad = (int) $filtros['id_especialidad'];
                $query->whereHas('especialidades', fn ($q) => $q->where('especialidades.id_especialidad', $idEspecialidad));
            }

            if (
                ($filtros['dia_semana'] !== '' && $filtros['dia_semana'] !== null) ||
                ($filtros['franja_horaria'] !== '' && $filtros['franja_horaria'] !== null)
            ) {
                $query->whereHas('disponibilidades', function ($q) use ($filtros): void {
                    $q->where('estado', 'disponible');

                    if (! empty($filtros['dia_semana'])) {
                        $q->where('dia_semana', $filtros['dia_semana']);
                    }

                    if (! empty($filtros['franja_horaria']) && isset(self::FRANJAS_HORARIAS[$filtros['franja_horaria']])) {
                        [$inicio, $fin] = self::FRANJAS_HORARIAS[$filtros['franja_horaria']];
                        $q->whereBetween('hora_inicio', [$inicio, $fin]);
                    }
                });
            }

            $psicologos = $query->get();
        }

        return view('index', [
            'especialidades' => $especialidades,
            'psicologos' => $psicologos,
            'busquedaRealizada' => $busquedaRealizada,
            'filtros' => $filtros,
        ]);
    }
}
