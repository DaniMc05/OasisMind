<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string $rolEsperado): Response
    {
        $usuario = $request->user()?->loadMissing('rol');

        if (! $usuario) {
            return redirect(route('home') . '#login-form')
                ->withErrors(['login' => 'Inicia sesión para acceder a esta sección.']);
        }

        if ($usuario->estado !== 'activo') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect(route('home') . '#login-form')
                ->withErrors(['login' => 'Tu cuenta no está activa.']);
        }

        $rolActual = mb_strtolower(trim($usuario->rol?->nombre ?? ''));

        if ($rolActual !== mb_strtolower(trim($rolEsperado))) {
            if (in_array($rolActual, ['admin', 'psicologo', 'paciente'], true)) {
                return redirect()->route($rolActual . '.panel')
                    ->with('error', 'No tienes permisos para acceder a esa sección.');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect(route('home') . '#login-form')
                ->withErrors(['login' => 'Tu usuario no tiene un rol válido asignado.']);
        }

        return $next($request);
    }
}
