<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\Psicologo;
use App\Models\Rol;
use App\Models\Usuario;
use Database\Seeders\EspecialidadSeeder;
use Database\Seeders\RolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_no_contiene_prevent_default_y_carga_especialidades_desde_bd(): void
    {
        $this->seed(EspecialidadSeeder::class);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertDontSee('event.preventDefault()', false);
        $response->assertSee('Psicología Clínica');
        $response->assertSee('action="' . route('login.store') . '"', false);
    }

    public function test_login_redirige_a_panel_segun_rol_muestra_cerrar_sesion_y_protege_rutas(): void
    {
        $this->seed(RolSeeder::class);

        $rolAdmin = Rol::obtenerOCrearPorNombre('admin');
        Usuario::create([
            'id_rol' => $rolAdmin->id_rol,
            'nombres' => 'Admin',
            'apellidos' => 'Oasis',
            'documento' => '100000001',
            'correo' => 'admin@example.com',
            'contrasena' => Hash::make('admin12345'),
            'estado' => 'activo',
        ]);

        // Invitado no puede entrar a rutas protegidas
        $this->get(route('admin.panel'))->assertRedirect(route('home') . '#login-form');
        $this->get(route('psicologo.panel'))->assertRedirect(route('home') . '#login-form');
        $this->get(route('paciente.panel'))->assertRedirect(route('home') . '#login-form');

        $this->post(route('login.store'), [
            'correo' => 'admin@example.com',
            'contrasena' => 'admin12345',
        ])->assertRedirect(route('admin.panel'));

        $this->get(route('admin.panel'))
            ->assertStatus(200)
            ->assertSee('Panel de Administración')
            ->assertSee('Cerrar sesión');

        // Admin intentando entrar al panel de paciente es redirigido a su propio panel con error
        $this->get(route('paciente.panel'))
            ->assertRedirect(route('admin.panel'))
            ->assertSessionHas('error');

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('registro.paciente.store'), [
            'nombres' => 'Sofía',
            'apellidos' => 'López',
            'documento' => '1001122334',
            'correo' => 'sofia@example.com',
            'contrasena' => 'miClave123',
            'terms' => '1',
        ]);

        $this->post(route('login.store'), [
            'correo' => 'sofia@example.com',
            'contrasena' => 'claveIncorrecta',
        ])->assertRedirect(route('home') . '#login-form')
            ->assertSessionHasErrors('login');

        $this->post(route('login.store'), [
            'correo' => 'sofia@example.com',
            'contrasena' => 'miClave123',
        ])->assertRedirect(route('paciente.panel'));

        $this->get(route('paciente.panel'))
            ->assertStatus(200)
            ->assertSee('Sofía López')
            ->assertSee('Cerrar sesión')
            ->assertSee('Chatbot IA');
    }

    public function test_flujo_completo_admin_psicologo_paciente_y_busqueda(): void
    {
        $this->seed([RolSeeder::class, EspecialidadSeeder::class]);

        $rolAdmin = Rol::obtenerOCrearPorNombre('admin');
        $rolPsicologo = Rol::obtenerOCrearPorNombre('psicologo');
        $rolPaciente = Rol::obtenerOCrearPorNombre('paciente');
        $especialidad = Especialidad::where('nombre', 'Psicología Clínica')->firstOrFail();

        $admin = Usuario::create([
            'id_rol' => $rolAdmin->id_rol,
            'nombres' => 'Admin',
            'apellidos' => 'Principal',
            'documento' => '111000',
            'correo' => 'admin2@example.com',
            'contrasena' => Hash::make('clave12345'),
            'estado' => 'activo',
        ]);

        $usuarioPsico = Usuario::create([
            'id_rol' => $rolPsicologo->id_rol,
            'nombres' => 'Mateo',
            'apellidos' => 'Vargas',
            'documento' => '555444333',
            'correo' => 'mateo@example.com',
            'contrasena' => Hash::make('clave12345'),
            'estado' => 'activo',
        ]);

        $psicologo = Psicologo::create([
            'id_usuario' => $usuarioPsico->id_usuario,
            'tarjeta_profesional' => 'TP-777111',
            'experiencia' => 'Terapia clínica.',
            'estado' => 'pendiente',
        ]);

        $paciente = Usuario::create([
            'id_rol' => $rolPaciente->id_rol,
            'nombres' => 'Camila',
            'apellidos' => 'Rojas',
            'documento' => '222333444',
            'correo' => 'camila@example.com',
            'contrasena' => Hash::make('clave12345'),
            'estado' => 'activo',
        ]);

        $this->actingAs($usuarioPsico)
            ->get(route('psicologo.panel'))
            ->assertStatus(200)
            ->assertSee('Cerrar sesión');

        // Admin activa al psicólogo
        $this->actingAs($admin)
            ->patch(route('admin.psicologos.update', $psicologo), ['estado' => 'activo'])
            ->assertRedirect(route('admin.panel'));

        // Psicólogo configura su perfil y disponibilidad
        $this->actingAs($usuarioPsico)
            ->patch(route('psicologo.perfil.update'), [
                'telefono' => '3105556677',
                'experiencia' => 'Experiencia actualizada en consulta.',
                'especialidades' => [$especialidad->id_especialidad],
            ])
            ->assertRedirect(route('psicologo.panel'));

        $this->actingAs($usuarioPsico)
            ->post(route('psicologo.disponibilidad.store'), [
                'dia_semana' => 'lunes',
                'hora_inicio' => '09:00',
                'hora_fin' => '11:00',
                'estado' => 'disponible',
            ])
            ->assertRedirect(route('psicologo.panel'));

        // Buscador público encuentra al psicólogo activo
        $this->get(route('home', [
            'buscar' => '1',
            'id_especialidad' => $especialidad->id_especialidad,
            'dia_semana' => 'lunes',
            'franja_horaria' => 'manana',
        ]))->assertStatus(200)
            ->assertSee('Mateo Vargas');

        // Paciente agenda cita, registra pago y usa el chatbot
        $this->actingAs($paciente)
            ->post(route('paciente.citas.store'), [
                'id_psicologo' => $psicologo->id_psicologo,
                'fecha' => now()->addDay()->format('Y-m-d'),
                'hora' => '10:00',
                'motivo' => 'Consulta inicial de ansiedad',
            ])
            ->assertRedirect(route('paciente.panel'));

        $cita = Cita::firstOrFail();

        $this->actingAs($paciente)
            ->post(route('paciente.pagos.store'), [
                'id_cita' => $cita->id_cita,
                'monto' => 120000,
                'metodo_pago' => 'pse',
            ])
            ->assertRedirect(route('paciente.panel'));

        $this->actingAs($paciente)
            ->postJson(route('paciente.chatbot'), ['mensaje' => 'Tengo ansiedad'])
            ->assertOk()
            ->assertJsonStructure(['respuesta', 'hora']);

        // Psicólogo registra historial y diagnóstico
        $this->actingAs($usuarioPsico)
            ->post(route('psicologo.historial.store'), [
                'id_cita' => $cita->id_cita,
                'observaciones' => 'Paciente colaboradora.',
                'evolucion' => 'Buena disposición inicial.',
                'diagnostico' => 'Ansiedad leve',
                'descripcion' => 'Seguimiento semanal recomendado.',
            ])
            ->assertRedirect(route('psicologo.panel'));

        $this->assertDatabaseHas('historial', ['id_cita' => $cita->id_cita]);
        $this->assertDatabaseHas('diagnosticos', ['diagnostico' => 'Ansiedad leve']);
        $this->assertDatabaseHas('pagos', ['id_cita' => $cita->id_cita, 'metodo_pago' => 'pse']);
    }

    public function test_paciente_psicologo_y_admin_pueden_eliminar_su_propia_cuenta(): void
    {
        $this->seed(RolSeeder::class);

        $rolAdmin = Rol::obtenerOCrearPorNombre('admin');
        $rolPsicologo = Rol::obtenerOCrearPorNombre('psicologo');
        $rolPaciente = Rol::obtenerOCrearPorNombre('paciente');

        $admin = Usuario::create([
            'id_rol' => $rolAdmin->id_rol,
            'nombres' => 'Admin',
            'apellidos' => 'Borrar',
            'documento' => '7001',
            'correo' => 'admin.del@example.com',
            'contrasena' => Hash::make('clave12345'),
            'estado' => 'activo',
        ]);

        $psicoUsuario = Usuario::create([
            'id_rol' => $rolPsicologo->id_rol,
            'nombres' => 'Psico',
            'apellidos' => 'Borrar',
            'documento' => '7002',
            'correo' => 'psico.del@example.com',
            'contrasena' => Hash::make('clave12345'),
            'estado' => 'activo',
        ]);

        $psicologo = Psicologo::create([
            'id_usuario' => $psicoUsuario->id_usuario,
            'tarjeta_profesional' => 'TP-7002',
            'estado' => 'activo',
        ]);

        $paciente = Usuario::create([
            'id_rol' => $rolPaciente->id_rol,
            'nombres' => 'Paciente',
            'apellidos' => 'Borrar',
            'documento' => '7003',
            'correo' => 'pac.del@example.com',
            'contrasena' => Hash::make('clave12345'),
            'estado' => 'activo',
        ]);

        $cita = Cita::create([
            'id_usuario' => $paciente->id_usuario,
            'id_psicologo' => $psicologo->id_psicologo,
            'fecha' => now()->addDay()->format('Y-m-d'),
            'hora' => '09:00',
            'motivo' => 'Prueba de borrado',
            'estado' => 'programada',
        ]);

        // Contraseña incorrecta no borra la cuenta
        $this->actingAs($paciente)
            ->from(route('paciente.panel'))
            ->delete(route('cuenta.destroy'), ['contrasena_actual' => 'incorrecta'])
            ->assertRedirect(route('paciente.panel'))
            ->assertSessionHasErrors('contrasena_actual');

        $this->assertDatabaseHas('usuarios', ['id_usuario' => $paciente->id_usuario]);

        // Los 3 paneles muestran el formulario de eliminación y un solo botón de Cerrar sesión
        $pacPanel = $this->actingAs($paciente)->get(route('paciente.panel'));
        $pacPanel->assertSee(route('cuenta.destroy'), false);
        $this->assertSame(1, substr_count($pacPanel->getContent(), 'Cerrar sesión'));

        $psicoPanel = $this->actingAs($psicoUsuario)->get(route('psicologo.panel'));
        $psicoPanel->assertSee(route('cuenta.destroy'), false);
        $this->assertSame(1, substr_count($psicoPanel->getContent(), 'Cerrar sesión'));

        $adminPanel = $this->actingAs($admin)->get(route('admin.panel'));
        $adminPanel->assertSee(route('cuenta.destroy'), false);
        $this->assertSame(1, substr_count($adminPanel->getContent(), 'Cerrar sesión'));

        // Paciente elimina su cuenta (limpiando cita asociada sin fallo de FK)
        $this->actingAs($paciente)
            ->delete(route('cuenta.destroy'), ['contrasena_actual' => 'clave12345'])
            ->assertRedirect(route('home') . '#login-form')
            ->assertSessionHas('success');

        $this->assertGuest();
        $this->assertDatabaseMissing('usuarios', ['id_usuario' => $paciente->id_usuario]);
        $this->assertDatabaseMissing('citas', ['id_cita' => $cita->id_cita]);

        // Psicólogo elimina su cuenta
        $this->actingAs($psicoUsuario)
            ->delete(route('cuenta.destroy'), ['contrasena_actual' => 'clave12345'])
            ->assertRedirect(route('home') . '#login-form');

        $this->assertGuest();
        $this->assertDatabaseMissing('usuarios', ['id_usuario' => $psicoUsuario->id_usuario]);
        $this->assertDatabaseMissing('psicologos', ['id_psicologo' => $psicologo->id_psicologo]);

        // Admin elimina su cuenta
        $this->actingAs($admin)
            ->delete(route('cuenta.destroy'), ['contrasena_actual' => 'clave12345'])
            ->assertRedirect(route('home') . '#login-form');

        $this->assertGuest();
        $this->assertDatabaseMissing('usuarios', ['id_usuario' => $admin->id_usuario]);
    }
}
