<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Documento;
use App\Models\Pago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CuentaController extends Controller
{
    public function destroy(Request $request): RedirectResponse
    {
        $usuario = Auth::user()->loadMissing('psicologo');

        $datos = $request->validate([
            'contrasena_actual' => ['required', 'string'],
        ], [
            'contrasena_actual.required' => 'Ingresa tu contraseña actual para confirmar la eliminación.',
        ]);

        if (! Hash::check($datos['contrasena_actual'], $usuario->contrasena)) {
            return back()
                ->with('tab', 'inicio')
                ->withErrors(['contrasena_actual' => 'La contraseña actual no es correcta.']);
        }

        $rutasDocumentos = DB::transaction(function () use ($usuario): array {
            $idPsicologo = $usuario->psicologo?->id_psicologo;

            $citaIds = Cita::query()
                ->where('id_usuario', $usuario->id_usuario)
                ->when($idPsicologo, fn ($q) => $q->orWhere('id_psicologo', $idPsicologo))
                ->pluck('id_cita');

            $rutas = [];
            if ($citaIds->isNotEmpty()) {
                $rutas = Documento::query()
                    ->whereHas('historial', fn ($q) => $q->whereIn('id_cita', $citaIds))
                    ->pluck('ruta_archivo')
                    ->filter()
                    ->all();

                Pago::query()
                    ->where('id_usuario', $usuario->id_usuario)
                    ->orWhereIn('id_cita', $citaIds)
                    ->delete();

                Cita::query()->whereIn('id_cita', $citaIds)->delete();
            } else {
                Pago::query()->where('id_usuario', $usuario->id_usuario)->delete();
            }

            $usuario->delete();

            return $rutas;
        });

        foreach ($rutasDocumentos as $ruta) {
            Storage::delete($ruta);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('home') . '#login-form')
            ->with('success', 'Tu cuenta ha sido eliminada permanentemente.');
    }
}
