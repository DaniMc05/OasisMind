<?php

namespace Tests\Feature;

use App\Models\Psicologo;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistroTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_registro_muestra_selector_paciente_y_psicologo(): void
    {
        $response = $this->get(route('registro'));

        $response->assertStatus(200);
        $response->assertSee(route('registro.paciente'), false);
        $response->assertSee(route('registro.psicologo'), false);
    }

    public function test_formularios_paciente_y_psicologo_estan_separados_y_sin_prevent_default(): void
    {
        $pacienteView = $this->get(route('registro.paciente'));
        $pacienteView->assertStatus(200);
        $pacienteView->assertSee('action="' . route('registro.paciente.store') . '"', false);
        $pacienteView->assertDontSee('event.preventDefault()', false);
        $pacienteView->assertDontSee('name="tarjeta_profesional"', false);

        $psicologoView = $this->get(route('registro.psicologo'));
        $psicologoView->assertStatus(200);
        $psicologoView->assertSee('action="' . route('registro.psicologo.store') . '"', false);
        $psicologoView->assertDontSee('event.preventDefault()', false);
        $psicologoView->assertSee('name="tarjeta_profesional"', false);
    }

    public function test_registro_paciente_crea_usuario_y_redirige_a_login(): void
    {
        $response = $this->post(route('registro.paciente.store'), [
            'nombres' => 'Ana María',
            'apellidos' => 'Pérez Gómez',
            'documento' => '1000222333',
            'fecha_nacimiento' => '1998-05-14',
            'telefono' => '3001234567',
            'correo' => 'Ana.Paciente@Example.com',
            'contrasena' => 'secreto123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('home') . '#login-form');
        $response->assertSessionHas('success');

        $usuario = Usuario::where('correo', 'ana.paciente@example.com')->first();
        $this->assertNotNull($usuario);
        $this->assertSame('Ana María', $usuario->nombres);
        $this->assertSame('activo', $usuario->estado);
        $this->assertTrue(Hash::check('secreto123', $usuario->contrasena));

        $rol = Rol::find($usuario->id_rol);
        $this->assertNotNull($rol);
        $this->assertSame('paciente', $rol->nombre);
        $this->assertDatabaseCount('psicologos', 0);
    }

    public function test_registro_psicologo_crea_usuario_y_perfil_psicologo_pendiente(): void
    {
        $response = $this->post(route('registro.psicologo.store'), [
            'nombres' => 'Carlos',
            'apellidos' => 'Ruiz Mora',
            'documento' => '1099888777',
            'fecha_nacimiento' => '1989-11-20',
            'telefono' => '3119876543',
            'correo' => 'carlos.psico@example.com',
            'tarjeta_profesional' => 'TP-987654',
            'experiencia' => '8 años en terapia cognitivo-conductual.',
            'contrasena' => 'claveSegura99',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('home') . '#login-form');
        $response->assertSessionHas('success');

        $usuario = Usuario::where('correo', 'carlos.psico@example.com')->first();
        $this->assertNotNull($usuario);
        $this->assertTrue(Hash::check('claveSegura99', $usuario->contrasena));

        $rol = Rol::find($usuario->id_rol);
        $this->assertNotNull($rol);
        $this->assertSame('psicologo', $rol->nombre);

        $psicologo = Psicologo::where('id_usuario', $usuario->id_usuario)->first();
        $this->assertNotNull($psicologo);
        $this->assertSame('TP-987654', $psicologo->tarjeta_profesional);
        $this->assertSame('pendiente', $psicologo->estado);
    }

    public function test_registro_psicologo_requiere_tarjeta_profesional_y_valida_duplicados(): void
    {
        $responseSinTarjeta = $this->from(route('registro.psicologo'))
            ->post(route('registro.psicologo.store'), [
                'nombres' => 'Laura',
                'apellidos' => 'Díaz',
                'documento' => '1055444333',
                'correo' => 'laura@example.com',
                'contrasena' => 'clave12345',
                'terms' => '1',
            ]);

        $responseSinTarjeta->assertRedirect(route('registro.psicologo'));
        $responseSinTarjeta->assertSessionHasErrors('tarjeta_profesional');
        $this->assertDatabaseCount('usuarios', 0);

        $this->post(route('registro.paciente.store'), [
            'nombres' => 'Paciente',
            'apellidos' => 'Uno',
            'documento' => '999888777',
            'correo' => 'repetido@example.com',
            'contrasena' => 'clave12345',
            'terms' => '1',
        ]);

        $responseDuplicado = $this->from(route('registro.paciente'))
            ->post(route('registro.paciente.store'), [
                'nombres' => 'Paciente',
                'apellidos' => 'Dos',
                'documento' => '999888777',
                'correo' => 'repetido@example.com',
                'contrasena' => 'corta',
            ]);

        $responseDuplicado->assertSessionHasErrors(['documento', 'correo', 'contrasena', 'terms']);
    }
}
