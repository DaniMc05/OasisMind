<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Historial;
use App\Models\Ia;
use App\Models\Notificacion;
use App\Models\Pago;
use App\Models\Psicologo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PacienteController extends Controller
{
    public function index(): View
    {
        $usuario = Auth::user()->loadMissing('rol');

        $psicologosActivos = Psicologo::with(['usuario', 'especialidades', 'disponibilidades'])
            ->where('estado', 'activo')
            ->whereHas('usuario', fn ($q) => $q->where('estado', 'activo'))
            ->get();

        $citas = Cita::with(['psicologo.usuario', 'historial', 'pagos'])
            ->where('id_usuario', $usuario->id_usuario)
            ->orderByDesc('fecha')
            ->orderByDesc('hora')
            ->get();

        $proximaCita = Cita::with('psicologo.usuario')
            ->where('id_usuario', $usuario->id_usuario)
            ->whereIn('estado', ['programada', 'confirmada'])
            ->whereDate('fecha', '>=', today())
            ->orderBy('fecha')
            ->orderBy('hora')
            ->first();

        $historiales = Historial::with(['cita.psicologo.usuario', 'diagnosticos', 'documentos'])
            ->whereHas('cita', fn ($q) => $q->where('id_usuario', $usuario->id_usuario))
            ->orderByDesc('fecha_registro')
            ->get();

        $pagos = Pago::with('cita')
            ->where('id_usuario', $usuario->id_usuario)
            ->orderByDesc('fecha_pago')
            ->get();

        $notificaciones = Notificacion::where('id_usuario', $usuario->id_usuario)
            ->orderByDesc('fecha_envio')
            ->limit(10)
            ->get();

        return view('paciente.panel', [
            'usuario' => $usuario,
            'psicologosActivos' => $psicologosActivos,
            'citas' => $citas,
            'proximaCita' => $proximaCita,
            'historiales' => $historiales,
            'pagos' => $pagos,
            'notificaciones' => $notificaciones,
        ]);
    }

    public function crearCita(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'id_psicologo' => ['required', 'integer', 'exists:psicologos,id_psicologo'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'motivo' => ['required', 'string', 'max:1000'],
        ], [
            'fecha.after_or_equal' => 'La fecha de la cita debe ser hoy o posterior.',
        ]);

        $psicologo = Psicologo::where('id_psicologo', $datos['id_psicologo'])
            ->where('estado', 'activo')
            ->first();

        if (! $psicologo) {
            return redirect()->route('paciente.panel')
                ->with('tab', 'agendar')
                ->withErrors(['id_psicologo' => 'El psicólogo seleccionado aún no está activo.']);
        }

        Cita::create([
            'id_usuario' => Auth::id(),
            'id_psicologo' => $psicologo->id_psicologo,
            'fecha' => $datos['fecha'],
            'hora' => $datos['hora'],
            'motivo' => $datos['motivo'],
            'estado' => 'programada',
            'fecha_creacion' => now(),
        ]);

        return redirect()->route('paciente.panel')
            ->with('tab', 'agendar')
            ->with('success', 'Cita solicitada correctamente.');
    }

    public function cancelarCita(Cita $cita): RedirectResponse
    {
        if ($cita->id_usuario !== Auth::id()) {
            abort(403);
        }

        $cita->update(['estado' => 'cancelada']);

        return redirect()->route('paciente.panel')
            ->with('tab', 'agendar')
            ->with('success', 'Cita cancelada.');
    }

    public function registrarPago(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'id_cita' => ['required', 'integer', 'exists:citas,id_cita'],
            'monto' => ['required', 'numeric', 'min:1'],
            'metodo_pago' => ['required', 'in:tarjeta,transferencia,pse,efectivo'],
            'referencia' => ['nullable', 'string', 'max:100'],
        ]);

        $cita = Cita::findOrFail($datos['id_cita']);

        if ($cita->id_usuario !== Auth::id()) {
            abort(403);
        }

        Pago::create([
            'id_usuario' => Auth::id(),
            'id_cita' => $cita->id_cita,
            'monto' => $datos['monto'],
            'metodo_pago' => $datos['metodo_pago'],
            'estado' => 'pendiente',
            'referencia' => ! empty($datos['referencia']) ? $datos['referencia'] : 'REF-' . strtoupper(substr(uniqid(), -6)),
            'fecha_pago' => now(),
        ]);

        return redirect()->route('paciente.panel')
            ->with('tab', 'pagos')
            ->with('success', 'Pago registrado y enviado a validación.');
    }

    public function chatbotMensaje(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'mensaje' => ['required', 'string', 'max:1000'],
        ]);

        Ia::firstOrCreate(
            ['id_usuario' => Auth::id()],
            ['estado' => 'activo', 'fecha_activacion' => now()]
        );

        $texto = mb_strtolower($datos['mensaje']);
        $respuesta = match (true) {
            str_contains($texto, 'ansiedad') || str_contains($texto, 'estres') || str_contains($texto, 'estrés') => 'Entiendo que estás pasando por un momento de tensión. Prueba inhalar 4 segundos, sostener 4 y exhalar en 6. Si deseas acompañamiento profesional, puedes agendar una cita en la pestaña "Psicólogos y citas".',
            str_contains($texto, 'triste') || str_contains($texto, 'solo') || str_contains($texto, 'mal') => 'Gracias por compartir cómo te sientes. No estás solo; hablar con un profesional puede ayudarte a ordenar lo que sientes. También puedes comunicarte con la Línea 106 si necesitas orientación inmediata.',
            str_contains($texto, 'cita') || str_contains($texto, 'psicologo') || str_contains($texto, 'psicólogo') => 'Puedes elegir un psicólogo activo y reservar fecha y hora directamente desde la pestaña "Psicólogos y citas".',
            default => 'Te escucho. Cuéntame un poco más sobre cómo te has sentido hoy, o si prefieres puedes agendar una sesión con uno de nuestros psicólogos.',
        };

        return response()->json([
            'respuesta' => $respuesta,
            'hora' => now()->format('H:i'),
        ]);
    }
}
