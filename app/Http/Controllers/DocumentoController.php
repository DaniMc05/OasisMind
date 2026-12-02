<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentoController extends Controller
{
    public function descargar(Documento $documento): StreamedResponse
    {
        $usuario = Auth::user()->loadMissing(['rol', 'psicologo']);
        $cita = $documento->loadMissing('historial.cita')->historial?->cita;

        $esAdmin = $usuario->rol?->nombre === 'admin';
        $esPacienteDueno = $cita && $cita->id_usuario === $usuario->id_usuario;
        $esPsicologoDueno = $cita && $usuario->psicologo && $cita->id_psicologo === $usuario->psicologo->id_psicologo;

        if (! $esAdmin && ! $esPacienteDueno && ! $esPsicologoDueno) {
            abort(403);
        }

        if (! Storage::exists($documento->ruta_archivo)) {
            abort(404);
        }

        return Storage::download($documento->ruta_archivo, $documento->nombre . ($documento->tipo ? '.' . $documento->tipo : ''));
    }
}
