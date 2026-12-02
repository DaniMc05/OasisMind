<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\Notificacion;
use App\Models\Pago;
use App\Models\Psicologo;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $usuario = Auth::user()->loadMissing('rol');

        $stats = [
            'usuarios_activos' => Usuario::where('estado', 'activo')->count(),
            'citas_registradas' => Cita::count(),
            'pagos_aprobados' => (float) Pago::where('estado', 'aprobado')->sum('monto'),
            'psicologos_pendientes' => Psicologo::where('estado', 'pendiente')->count(),
        ];

        return view('admin.panel', [
            'usuario' => $usuario,
            'stats' => $stats,
            'usuarios' => Usuario::with('rol')->orderByDesc('id_usuario')->get(),
            'roles' => Rol::orderBy('id_rol')->get(),
            'psicologos' => Psicologo::with(['usuario', 'especialidades'])->orderByDesc('id_psicologo')->get(),
            'especialidades' => Especialidad::orderBy('nombre')->get(),
            'pagos' => Pago::with(['usuario', 'cita'])->orderByDesc('id_pago')->get(),
            'notificaciones' => Notificacion::with('usuario')->orderByDesc('id_notificacion')->limit(20)->get(),
        ]);
    }

    public function actualizarUsuario(Request $request, Usuario $usuario): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:activo,inactivo,bloqueado'],
            'id_rol' => ['nullable', 'integer', 'exists:roles,id_rol'],
        ]);

        $usuario->update([
            'estado' => $datos['estado'],
            'id_rol' => $datos['id_rol'] ?? $usuario->id_rol,
        ]);

        return redirect()->route('admin.panel')
            ->with('tab', 'usuarios')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function actualizarPsicologo(Request $request, Psicologo $psicologo): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:activo,inactivo,pendiente'],
            'especialidades' => ['nullable', 'array'],
            'especialidades.*' => ['integer', 'exists:especialidades,id_especialidad'],
        ]);

        $psicologo->update(['estado' => $datos['estado']]);

        if ($request->has('especialidades')) {
            $psicologo->especialidades()->sync($datos['especialidades'] ?? []);
        }

        return redirect()->route('admin.panel')
            ->with('tab', 'psicologos')
            ->with('success', 'Estado del psicólogo actualizado correctamente.');
    }

    public function crearEspecialidad(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:especialidades,nombre'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ], [
            'nombre.required' => 'Ingresa el nombre de la especialidad.',
            'nombre.unique' => 'Esta especialidad ya existe.',
        ]);

        Especialidad::create($datos);

        return redirect()->route('admin.panel')
            ->with('tab', 'especialidades')
            ->with('success', 'Especialidad creada correctamente.');
    }

    public function eliminarEspecialidad(Especialidad $especialidad): RedirectResponse
    {
        $especialidad->delete();

        return redirect()->route('admin.panel')
            ->with('tab', 'especialidades')
            ->with('success', 'Especialidad eliminada.');
    }

    public function actualizarPago(Request $request, Pago $pago): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:pendiente,aprobado,rechazado,reembolsado'],
        ]);

        $pago->update(['estado' => $datos['estado']]);

        return redirect()->route('admin.panel')
            ->with('tab', 'pagos')
            ->with('success', 'Estado del pago actualizado.');
    }

    public function enviarNotificacion(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'id_usuario' => ['required', 'integer', 'exists:usuarios,id_usuario'],
            'titulo' => ['required', 'string', 'max:150'],
            'tipo' => ['nullable', 'string', 'max:50'],
            'mensaje' => ['required', 'string'],
        ]);

        Notificacion::create([
            'id_usuario' => $datos['id_usuario'],
            'titulo' => $datos['titulo'],
            'tipo' => ! empty($datos['tipo']) ? $datos['tipo'] : 'sistema',
            'mensaje' => $datos['mensaje'],
            'leida' => 0,
            'fecha_envio' => now(),
        ]);

        return redirect()->route('admin.panel')
            ->with('tab', 'notificaciones')
            ->with('success', 'Notificación enviada correctamente.');
    }
}
