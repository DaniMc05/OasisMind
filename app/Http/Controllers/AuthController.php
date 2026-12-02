<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'correo' => ['required', 'string', 'email'],
            'contrasena' => ['required', 'string'],
        ], [
            'correo.required' => 'Ingresa tu correo electrónico.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'contrasena.required' => 'Ingresa tu contraseña.',
        ]);

        $usuario = Usuario::with('rol')
            ->where('correo', strtolower($credenciales['correo']))
            ->first();

        if (! $usuario || ! Hash::check($credenciales['contrasena'], $usuario->contrasena)) {
            return redirect(route('home') . '#login-form')
                ->withInput($request->only('correo'))
                ->withErrors(['login' => 'Correo o contraseña incorrectos.']);
        }

        if ($usuario->estado !== 'activo') {
            return redirect(route('home') . '#login-form')
                ->withInput($request->only('correo'))
                ->withErrors(['login' => 'Tu cuenta se encuentra ' . $usuario->estado . ' y no puede iniciar sesión.']);
        }

        $rolNombre = mb_strtolower(trim($usuario->rol?->nombre ?? ''));

        if (! in_array($rolNombre, ['admin', 'psicologo', 'paciente'], true)) {
            return redirect(route('home') . '#login-form')
                ->withErrors(['login' => 'Tu usuario no tiene un rol válido asignado.']);
        }

        Auth::login($usuario);
        $request->session()->regenerate();

        $rutaPanel = route($rolNombre . '.panel');
        $intended = $request->session()->pull('url.intended');

        if ($intended && str_contains($intended, '/' . $rolNombre)) {
            return redirect()->to($intended);
        }

        return redirect()->to($rutaPanel);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
