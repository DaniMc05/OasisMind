<?php

namespace App\Http\Controllers;

use App\Models\Especialidad;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConfiguracionController extends Controller
{
    public function edit(): View
    {
        $usuario = Auth::user()->loadMissing(['rol', 'psicologo.especialidades']);
        $especialidades = Especialidad::orderBy('nombre')->get();

        return view('configuracion', [
            'usuario' => $usuario,
            'especialidades' => $especialidades,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $usuario = Auth::user()->loadMissing(['rol', 'psicologo']);

        $reglas = [
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'correo' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('usuarios', 'correo')->ignore($usuario->id_usuario, 'id_usuario'),
            ],
            'telefono' => ['nullable', 'string', 'max:20'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'quitar_avatar' => ['nullable', 'boolean'],
            'contrasena_nueva' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($usuario->psicologo) {
            $reglas['experiencia'] = ['nullable', 'string', 'max:2000'];
            $reglas['especialidades'] = ['nullable', 'array'];
            $reglas['especialidades.*'] = ['integer', 'exists:especialidades,id_especialidad'];
        }

        $datos = $request->validate($reglas, [
            'nombres.required' => 'Ingresa tus nombres.',
            'apellidos.required' => 'Ingresa tus apellidos.',
            'correo.required' => 'Ingresa tu correo electrónico.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'correo.unique' => 'Este correo electrónico ya pertenece a otra cuenta.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'avatar.image' => 'El archivo seleccionado debe ser una imagen.',
            'avatar.mimes' => 'La foto debe ser JPG, PNG o WEBP.',
            'avatar.max' => 'La imagen no puede superar los 2 MB.',
            'contrasena_nueva.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'contrasena_nueva.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $camposUsuario = [
            'nombres' => $datos['nombres'],
            'apellidos' => $datos['apellidos'],
            'correo' => strtolower($datos['correo']),
            'telefono' => $datos['telefono'] ?? null,
            'fecha_nacimiento' => $datos['fecha_nacimiento'] ?? null,
        ];

        if (! empty($datos['contrasena_nueva'])) {
            $camposUsuario['contrasena'] = Hash::make($datos['contrasena_nueva']);
        }

        $usuario->update($camposUsuario);

        if ($usuario->psicologo) {
            $usuario->psicologo->update([
                'experiencia' => $datos['experiencia'] ?? null,
            ]);
            $usuario->psicologo->especialidades()->sync($datos['especialidades'] ?? []);
        }

        if ($request->boolean('quitar_avatar')) {
            $usuario->eliminarAvatar();
        } elseif ($request->hasFile('avatar')) {
            $archivo = $request->file('avatar');
            $extension = strtolower($archivo->getClientOriginalExtension() ?: 'png');
            $usuario->eliminarAvatar();
            Storage::disk('public')->putFileAs(
                'avatares',
                $archivo,
                'usuario_' . $usuario->id_usuario . '.' . $extension
            );
        }

        return redirect()->route('configuracion.edit')
            ->with('success', 'Tu perfil y configuración se actualizaron correctamente.');
    }

    public function avatar(Usuario $usuario): StreamedResponse
    {
        $ruta = $usuario->avatarPath();

        if (! $ruta) {
            abort(404);
        }

        return Storage::disk('public')->response($ruta, null, [
            'Cache-Control' => 'no-cache, must-revalidate',
        ]);
    }
}
