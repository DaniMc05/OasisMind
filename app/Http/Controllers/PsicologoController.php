<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Disponibilidad;
use App\Models\Documento;
use App\Models\Especialidad;
use App\Models\Historial;
use App\Models\Notificacion;
use App\Models\Psicologo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PsicologoController extends Controller
{
    public function index(): View
    {
        $usuario = Auth::user()->loadMissing(['rol', 'psicologo.especialidades']);
        $psicologo = $usuario->psicologo;

        $citas = $psicologo
            ? Cita::with(['usuario', 'historial'])
                ->where('id_psicologo', $psicologo->id_psicologo)
                ->orderByDesc('fecha')
                ->orderByDesc('hora')
                ->get()
            : collect();

        $disponibilidades = $psicologo
            ? Disponibilidad::where('id_psicologo', $psicologo->id_psicologo)
                ->orderBy('dia_semana')
                ->orderBy('hora_inicio')
                ->get()
            : collect();

        $historiales = $psicologo
            ? Historial::with(['cita.usuario', 'diagnosticos', 'documentos'])
                ->whereHas('cita', fn ($q) => $q->where('id_psicologo', $psicologo->id_psicologo))
                ->orderByDesc('fecha_registro')
                ->get()
            : collect();

        $notificaciones = Notificacion::where('id_usuario', $usuario->id_usuario)
            ->orderByDesc('fecha_envio')
            ->limit(10)
            ->get();

        return view('psicologo.panel', [
            'usuario' => $usuario,
            'psicologo' => $psicologo,
            'citas' => $citas,
            'disponibilidades' => $disponibilidades,
            'historiales' => $historiales,
            'especialidades' => Especialidad::orderBy('nombre')->get(),
            'notificaciones' => $notificaciones,
        ]);
    }

    public function actualizarCitaEstado(Request $request, Cita $cita): RedirectResponse
    {
        $psicologo = $this->psicologoActual();

        if ($cita->id_psicologo !== $psicologo->id_psicologo) {
            abort(403);
        }

        $datos = $request->validate([
            'estado' => ['required', 'in:programada,confirmada,completada,cancelada'],
        ]);

        $cita->update(['estado' => $datos['estado']]);

        return redirect()->route('psicologo.panel')
            ->with('tab', 'citas')
            ->with('success', 'Estado de la cita actualizado.');
    }

    public function guardarDisponibilidad(Request $request): RedirectResponse
    {
        $psicologo = $this->psicologoActual();

        $datos = $request->validate([
            'dia_semana' => ['required', 'in:lunes,martes,miercoles,jueves,viernes,sabado,domingo'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'estado' => ['required', 'in:disponible,no_disponible'],
        ], [
            'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ]);

        Disponibilidad::create([
            'id_psicologo' => $psicologo->id_psicologo,
            'dia_semana' => $datos['dia_semana'],
            'hora_inicio' => $datos['hora_inicio'],
            'hora_fin' => $datos['hora_fin'],
            'estado' => $datos['estado'],
        ]);

        return redirect()->route('psicologo.panel')
            ->with('tab', 'disponibilidad')
            ->with('success', 'Horario de disponibilidad guardado.');
    }

    public function eliminarDisponibilidad(Disponibilidad $disponibilidad): RedirectResponse
    {
        $psicologo = $this->psicologoActual();

        if ($disponibilidad->id_psicologo !== $psicologo->id_psicologo) {
            abort(403);
        }

        $disponibilidad->delete();

        return redirect()->route('psicologo.panel')
            ->with('tab', 'disponibilidad')
            ->with('success', 'Horario eliminado.');
    }

    public function guardarHistorial(Request $request): RedirectResponse
    {
        $psicologo = $this->psicologoActual();

        $datos = $request->validate([
            'id_cita' => ['required', 'integer', 'exists:citas,id_cita'],
            'observaciones' => ['required', 'string'],
            'evolucion' => ['nullable', 'string'],
            'diagnostico' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $cita = Cita::findOrFail($datos['id_cita']);

        if ($cita->id_psicologo !== $psicologo->id_psicologo) {
            abort(403);
        }

        DB::transaction(function () use ($datos, $cita): void {
            $historial = Historial::updateOrCreate(
                ['id_cita' => $cita->id_cita],
                [
                    'observaciones' => $datos['observaciones'],
                    'evolucion' => $datos['evolucion'] ?? null,
                    'fecha_registro' => now(),
                ]
            );

            if (! empty($datos['diagnostico'])) {
                Diagnostico::create([
                    'id_historial' => $historial->id_historial,
                    'diagnostico' => $datos['diagnostico'],
                    'descripcion' => $datos['descripcion'] ?? null,
                    'fecha_diagnostico' => now(),
                ]);
            }
        });

        return redirect()->route('psicologo.panel')
            ->with('tab', 'sesiones')
            ->with('success', 'Historial clínico guardado correctamente.');
    }

    public function subirDocumento(Request $request): RedirectResponse
    {
        $psicologo = $this->psicologoActual();

        $datos = $request->validate([
            'id_historial' => ['required', 'integer', 'exists:historial,id_historial'],
            'nombre' => ['required', 'string', 'max:150'],
            'archivo' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ], [
            'archivo.mimes' => 'Formato permitido: PDF, DOC, DOCX, JPG o PNG.',
            'archivo.max' => 'El archivo no puede superar los 5 MB.',
        ]);

        $historial = Historial::with('cita')->findOrFail($datos['id_historial']);

        if ($historial->cita?->id_psicologo !== $psicologo->id_psicologo) {
            abort(403);
        }

        $archivo = $request->file('archivo');
        $ruta = $archivo->store('documentos');

        Documento::create([
            'id_historial' => $historial->id_historial,
            'nombre' => $datos['nombre'],
            'tipo' => strtolower($archivo->getClientOriginalExtension()),
            'ruta_archivo' => $ruta,
            'fecha_subida' => now(),
        ]);

        return redirect()->route('psicologo.panel')
            ->with('tab', 'documentos')
            ->with('success', 'Documento clínico adjuntado correctamente.');
    }

    public function actualizarPerfil(Request $request): RedirectResponse
    {
        $usuario = Auth::user();
        $psicologo = $this->psicologoActual();

        $datos = $request->validate([
            'telefono' => ['nullable', 'string', 'max:20'],
            'experiencia' => ['nullable', 'string', 'max:2000'],
            'especialidades' => ['nullable', 'array'],
            'especialidades.*' => ['integer', 'exists:especialidades,id_especialidad'],
        ]);

        $usuario->update(['telefono' => $datos['telefono'] ?? null]);
        $psicologo->update(['experiencia' => $datos['experiencia'] ?? null]);
        $psicologo->especialidades()->sync($datos['especialidades'] ?? []);

        return redirect()->route('psicologo.panel')
            ->with('tab', 'inicio')
            ->with('success', 'Perfil profesional actualizado.');
    }

    private function psicologoActual(): Psicologo
    {
        $psicologo = Auth::user()?->psicologo;

        if (! $psicologo) {
            abort(403, 'No tienes perfil de psicólogo asociado.');
        }

        return $psicologo;
    }
}
