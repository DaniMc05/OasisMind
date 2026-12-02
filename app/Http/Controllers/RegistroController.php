<?php

namespace App\Http\Controllers;

use App\Models\Psicologo;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegistroController extends Controller
{
    public function index(): View
    {
        return view('registro');
    }

    public function createPaciente(): View
    {
        return view('registro_paciente');
    }

    public function createPsicologo(): View
    {
        return view('registro_psicologo');
    }

    public function storePaciente(Request $request): RedirectResponse
    {
        $datos = $request->validate($this->reglasBase(), $this->mensajesValidacion());

        DB::transaction(function () use ($datos): void {
            $this->crearUsuario($datos, 'paciente');
        });

        return redirect(route('home') . '#login-form')->with(
            'success',
            '¡Cuenta de paciente creada exitosamente! Ya puedes iniciar sesión con tu correo y contraseña.'
        );
    }

    public function storePsicologo(Request $request): RedirectResponse
    {
        $reglas = array_merge($this->reglasBase(), [
            'tarjeta_profesional' => ['required', 'string', 'max:50', 'unique:psicologos,tarjeta_profesional'],
            'experiencia' => ['nullable', 'string', 'max:2000'],
        ]);

        $datos = $request->validate($reglas, $this->mensajesValidacion());

        DB::transaction(function () use ($datos): void {
            $usuario = $this->crearUsuario($datos, 'psicologo');

            Psicologo::create([
                'id_usuario' => $usuario->id_usuario,
                'tarjeta_profesional' => $datos['tarjeta_profesional'],
                'experiencia' => $datos['experiencia'] ?? null,
                'estado' => 'pendiente',
            ]);
        });

        return redirect(route('home') . '#login-form')->with(
            'success',
            '¡Cuenta de psicólogo registrada exitosamente! Tu perfil profesional quedó pendiente de verificación.'
        );
    }

    /**
     * Reglas de validación compartidas para el registro de usuarios.
     *
     * @return array<string, array<int, string>>
     */
    private function reglasBase(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'documento' => ['required', 'string', 'max:30', 'unique:usuarios,documento'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'correo' => ['required', 'string', 'email', 'max:150', 'unique:usuarios,correo'],
            'contrasena' => ['required', 'string', 'min:8'],
            'terms' => ['accepted'],
        ];
    }

    /**
     * Mensajes de error de validación en español.
     *
     * @return array<string, string>
     */
    private function mensajesValidacion(): array
    {
        return [
            'nombres.required' => 'Ingresa tus nombres.',
            'nombres.max' => 'Los nombres no pueden superar los 100 caracteres.',
            'apellidos.required' => 'Ingresa tus apellidos.',
            'apellidos.max' => 'Los apellidos no pueden superar los 100 caracteres.',
            'documento.required' => 'Ingresa tu documento de identidad.',
            'documento.max' => 'El documento no puede superar los 30 caracteres.',
            'documento.unique' => 'Este documento de identidad ya se encuentra registrado.',
            'fecha_nacimiento.date' => 'Ingresa una fecha de nacimiento válida.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'telefono.max' => 'El teléfono no puede superar los 20 caracteres.',
            'correo.required' => 'Ingresa tu correo electrónico.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'correo.max' => 'El correo electrónico no puede superar los 150 caracteres.',
            'correo.unique' => 'Este correo electrónico ya está registrado.',
            'contrasena.required' => 'Ingresa una contraseña.',
            'contrasena.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'tarjeta_profesional.required' => 'Ingresa tu número de tarjeta profesional.',
            'tarjeta_profesional.max' => 'La tarjeta profesional no puede superar los 50 caracteres.',
            'tarjeta_profesional.unique' => 'Esta tarjeta profesional ya está registrada.',
            'experiencia.max' => 'La descripción de experiencia no puede superar los 2000 caracteres.',
            'terms.accepted' => 'Debes aceptar los Términos y Condiciones y la política de datos.',
        ];
    }

    /**
     * Crea el registro base en la tabla usuarios para el rol indicado.
     *
     * @param  array<string, mixed>  $datos
     */
    private function crearUsuario(array $datos, string $nombreRol): Usuario
    {
        $rol = Rol::obtenerOCrearPorNombre($nombreRol);

        return Usuario::create([
            'id_rol' => $rol->id_rol,
            'nombres' => $datos['nombres'],
            'apellidos' => $datos['apellidos'],
            'documento' => $datos['documento'],
            'correo' => strtolower($datos['correo']),
            'telefono' => $datos['telefono'] ?? null,
            'contrasena' => Hash::make($datos['contrasena']),
            'fecha_nacimiento' => $datos['fecha_nacimiento'] ?? null,
            'estado' => 'activo',
            'fecha_registro' => now(),
        ]);
    }
}
