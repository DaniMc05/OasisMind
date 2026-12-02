<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        $usuario = Auth::user()?->loadMissing('rol');
        $rol = mb_strtolower(trim($usuario?->rol?->nombre ?? ''));

        if ($usuario && $usuario->estado !== 'activo') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect(route('home') . '#login-form')
                ->withErrors(['login' => 'Tu cuenta no está activa.']);
        }

        return match ($rol) {
            'admin' => redirect()->route('admin.panel'),
            'psicologo' => redirect()->route('psicologo.panel'),
            'paciente' => redirect()->route('paciente.panel'),
            default => $this->cerrarSesionPorRolInvalido($request),
        };
    }

    private function cerrarSesionPorRolInvalido(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('home') . '#login-form')
            ->withErrors(['login' => 'Tu cuenta no tiene un rol válido asignado.']);
    }
}
