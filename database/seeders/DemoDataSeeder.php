<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\Disponibilidad;
use App\Models\Documento;
use App\Models\Especialidad;
use App\Models\Historial;
use App\Models\Ia;
use App\Models\Notificacion;
use App\Models\Pago;
use App\Models\Psicologo;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoDataSeeder extends Seeder
{
    private const CORREOS_PRINCIPALES = [
        'admin@oasismind.com',
        'psicologo@oasismind.com',
        'paciente@oasismind.com',
    ];

    public function run(): void
    {
        $this->call([
            RolSeeder::class,
            EspecialidadSeeder::class,
        ]);

        $this->limpiarDemoAnterior();

        $rolAdmin = Rol::obtenerOCrearPorNombre('admin');
        $rolPaciente = Rol::obtenerOCrearPorNombre('paciente');
        $rolPsicologo = Rol::obtenerOCrearPorNombre('psicologo');

        $password = Hash::make('12345678');

        $especialidadesExtra = [
            ['nombre' => 'Terapia de Pareja y Familia', 'descripcion' => 'Resolución de conflictos vinculares, comunicación afectiva y dinámica familiar.'],
            ['nombre' => 'Neuropsicología', 'descripcion' => 'Evaluación cognitiva, atención, memoria y rehabilitación neuropsicológica.'],
        ];

        foreach ($especialidadesExtra as $extra) {
            Especialidad::firstOrCreate(['nombre' => $extra['nombre']], ['descripcion' => $extra['descripcion']]);
        }

        $todasEspecialidades = Especialidad::orderBy('id_especialidad')->pluck('id_especialidad')->all();

        // 1. Único Administrador demo
        $admin = Usuario::updateOrCreate(
            ['correo' => 'admin@oasismind.com'],
            [
                'id_rol' => $rolAdmin->id_rol,
                'nombres' => 'Alejandra',
                'apellidos' => 'Vega Restrepo',
                'documento' => '1010101001',
                'telefono' => '3001000001',
                'contrasena' => $password,
                'fecha_nacimiento' => '1988-03-12',
                'estado' => 'activo',
                'fecha_registro' => now(),
            ]
        );

        // 2. Único Psicólogo demo (activo y con todo completo)
        $usuarioPsicologo = Usuario::updateOrCreate(
            ['correo' => 'psicologo@oasismind.com'],
            [
                'id_rol' => $rolPsicologo->id_rol,
                'nombres' => 'Laura',
                'apellidos' => 'Gómez Martínez',
                'documento' => '1020202001',
                'telefono' => '3102000001',
                'contrasena' => $password,
                'fecha_nacimiento' => '1989-07-18',
                'estado' => 'activo',
                'fecha_registro' => now(),
            ]
        );

        $psicologo = Psicologo::updateOrCreate(
            ['id_usuario' => $usuarioPsicologo->id_usuario],
            [
                'tarjeta_profesional' => 'TP-100200',
                'experiencia' => '9 años en terapia cognitivo-conductual, manejo de ansiedad, estrés laboral, orientación educativa y terapia familiar.',
                'estado' => 'activo',
            ]
        );

        $psicologo->especialidades()->sync($todasEspecialidades);

        $horarios = [
            ['dia_semana' => 'lunes', 'hora_inicio' => '08:00:00', 'hora_fin' => '12:00:00', 'estado' => 'disponible'],
            ['dia_semana' => 'martes', 'hora_inicio' => '13:00:00', 'hora_fin' => '17:00:00', 'estado' => 'disponible'],
            ['dia_semana' => 'miercoles', 'hora_inicio' => '18:00:00', 'hora_fin' => '21:00:00', 'estado' => 'disponible'],
            ['dia_semana' => 'jueves', 'hora_inicio' => '09:00:00', 'hora_fin' => '12:00:00', 'estado' => 'disponible'],
            ['dia_semana' => 'viernes', 'hora_inicio' => '14:00:00', 'hora_fin' => '18:00:00', 'estado' => 'disponible'],
            ['dia_semana' => 'sabado', 'hora_inicio' => '08:30:00', 'hora_fin' => '12:30:00', 'estado' => 'disponible'],
        ];

        foreach ($horarios as $horario) {
            Disponibilidad::firstOrCreate(
                [
                    'id_psicologo' => $psicologo->id_psicologo,
                    'dia_semana' => $horario['dia_semana'],
                    'hora_inicio' => $horario['hora_inicio'],
                    'hora_fin' => $horario['hora_fin'],
                ],
                ['estado' => $horario['estado']]
            );
        }

        // 3. Único Paciente demo (con todo completo)
        $paciente = Usuario::updateOrCreate(
            ['correo' => 'paciente@oasismind.com'],
            [
                'id_rol' => $rolPaciente->id_rol,
                'nombres' => 'Sofía',
                'apellidos' => 'Ramírez Duarte',
                'documento' => '1030303001',
                'telefono' => '3203000001',
                'contrasena' => $password,
                'fecha_nacimiento' => '1997-04-16',
                'estado' => 'activo',
                'fecha_registro' => now(),
            ]
        );

        // 4. 8 Citas variadas entre el paciente y el psicólogo
        $citasConfig = [
            ['motivo' => 'Evaluación inicial por ansiedad y sobrecarga académica.', 'fecha' => now()->subDays(28)->format('Y-m-d'), 'hora' => '09:00:00', 'estado' => 'completada', 'diagnostico' => 'Ansiedad situacional leve', 'descripcion' => 'Inicio de plan terapéutico con técnicas de respiración y reestructuración cognitiva.', 'observaciones' => 'Paciente colaboradora, refiere tensión constante antes de evaluaciones.', 'evolucion' => 'Comprende el modelo cognitivo y se compromete con registro diario.', 'doc' => ['nombre' => 'Evaluación Psicológica Inicial', 'archivo' => 'evaluacion-inicial.txt', 'contenido' => "OasisMind - Evaluación Inicial\nPaciente: Sofía Ramírez\nPsicóloga: Laura Gómez\nResumen: Plan semanal de manejo de ansiedad."]],
            ['motivo' => 'Sesión 2: Control de respiración y hábitos de sueño.', 'fecha' => now()->subDays(21)->format('Y-m-d'), 'hora' => '14:00:00', 'estado' => 'completada', 'diagnostico' => 'Insomnio transitorio asociado a estrés', 'descripcion' => 'Rutina de higiene del sueño y desconexión digital 60 minutos antes de dormir.', 'observaciones' => 'Reporta 6 horas continuas de sueño con menor despertar nocturno.', 'evolucion' => 'Mejoría progresiva en calidad de descanso y disminución de rumiación.', 'doc' => ['nombre' => 'Guía de Higiene del Sueño', 'archivo' => 'guia-sueno.txt', 'contenido' => "Guía Práctica de Higiene del Sueño\n1. Horario fijo.\n2. Evitar pantallas antes de dormir.\n3. Respiración 4-4-6."]],
            ['motivo' => 'Sesión 3: Manejo de límites laborales y descanso activo.', 'fecha' => now()->subDays(14)->format('Y-m-d'), 'hora' => '18:30:00', 'estado' => 'completada', 'diagnostico' => 'Estrés laboral moderado', 'descripcion' => 'Implementación de pausas activas y priorización de tareas diarias.', 'observaciones' => 'Identifica sobrecarga en entregas semanales.', 'evolucion' => 'Aplica técnicas de asertividad con resultados positivos.', 'doc' => null],
            ['motivo' => 'Sesión 4: Consolidación de herramientas emocionales.', 'fecha' => now()->subDays(7)->format('Y-m-d'), 'hora' => '10:00:00', 'estado' => 'completada', 'diagnostico' => 'Evolución emocional favorable', 'descripcion' => 'Continuar seguimiento preventivo quincenal.', 'observaciones' => 'Disminución notable de síntomas físicos de ansiedad.', 'evolucion' => 'Mantiene estabilidad emocional y autonomía en sus ejercicios.', 'doc' => ['nombre' => 'Informe de Evolución Clínica', 'archivo' => 'informe-evolucion.txt', 'contenido' => "Informe de Evolución\nEstado: Favorable.\nRecomendación: Sesiones quincenales de seguimiento."]],
            ['motivo' => 'Sesión de seguimiento y prevención de recaídas.', 'fecha' => now()->addDays(2)->format('Y-m-d'), 'hora' => '10:00:00', 'estado' => 'confirmada', 'diagnostico' => null],
            ['motivo' => 'Revisión de metas personales del mes.', 'fecha' => now()->addDays(5)->format('Y-m-d'), 'hora' => '15:00:00', 'estado' => 'programada', 'diagnostico' => null],
            ['motivo' => 'Taller individual de regulación emocional.', 'fecha' => now()->addDays(9)->format('Y-m-d'), 'hora' => '11:00:00', 'estado' => 'programada', 'diagnostico' => null],
            ['motivo' => 'Sesión reprogramada por cruce de horario laboral.', 'fecha' => now()->subDays(3)->format('Y-m-d'), 'hora' => '16:00:00', 'estado' => 'cancelada', 'diagnostico' => null],
        ];

        $citasCreadas = [];
        foreach ($citasConfig as $idx => $cfg) {
            $cita = Cita::firstOrCreate(
                [
                    'id_usuario' => $paciente->id_usuario,
                    'id_psicologo' => $psicologo->id_psicologo,
                    'motivo' => $cfg['motivo'],
                ],
                [
                    'fecha' => $cfg['fecha'],
                    'hora' => $cfg['hora'],
                    'estado' => $cfg['estado'],
                    'fecha_creacion' => now()->subDays(30 - $idx),
                ]
            );

            $citasCreadas[] = $cita;

            if (! empty($cfg['diagnostico'])) {
                $historial = Historial::firstOrCreate(
                    ['id_cita' => $cita->id_cita],
                    [
                        'observaciones' => $cfg['observaciones'],
                        'evolucion' => $cfg['evolucion'],
                        'fecha_registro' => $cfg['fecha'] . ' 12:00:00',
                    ]
                );

                Diagnostico::firstOrCreate(
                    ['id_historial' => $historial->id_historial, 'diagnostico' => $cfg['diagnostico']],
                    ['descripcion' => $cfg['descripcion'], 'fecha_diagnostico' => $cfg['fecha'] . ' 12:15:00']
                );

                if (! empty($cfg['doc'])) {
                    $ruta = 'documentos/' . $cfg['doc']['archivo'];
                    Storage::put($ruta, $cfg['doc']['contenido']);

                    Documento::firstOrCreate(
                        ['id_historial' => $historial->id_historial, 'nombre' => $cfg['doc']['nombre']],
                        [
                            'tipo' => 'txt',
                            'ruta_archivo' => $ruta,
                            'fecha_subida' => $cfg['fecha'] . ' 12:30:00',
                        ]
                    );
                }
            }
        }

        // 5. 6 Pagos en todos los métodos y estados para el Paciente (y auditables por Admin)
        $pagosConfig = [
            ['referencia' => 'PSE-100001', 'cita' => $citasCreadas[0], 'monto' => 120000.00, 'metodo_pago' => 'pse', 'estado' => 'aprobado', 'dias' => 28],
            ['referencia' => 'TRJ-100002', 'cita' => $citasCreadas[1], 'monto' => 120000.00, 'metodo_pago' => 'tarjeta', 'estado' => 'aprobado', 'dias' => 21],
            ['referencia' => 'TRF-100003', 'cita' => $citasCreadas[2], 'monto' => 120000.00, 'metodo_pago' => 'transferencia', 'estado' => 'aprobado', 'dias' => 14],
            ['referencia' => 'EFE-100004', 'cita' => $citasCreadas[3], 'monto' => 120000.00, 'metodo_pago' => 'efectivo', 'estado' => 'aprobado', 'dias' => 7],
            ['referencia' => 'PSE-100005', 'cita' => $citasCreadas[4], 'monto' => 125000.00, 'metodo_pago' => 'pse', 'estado' => 'pendiente', 'dias' => 1],
            ['referencia' => 'TRJ-100006', 'cita' => $citasCreadas[7], 'monto' => 120000.00, 'metodo_pago' => 'tarjeta', 'estado' => 'reembolsado', 'dias' => 3],
        ];

        foreach ($pagosConfig as $p) {
            Pago::firstOrCreate(
                ['referencia' => $p['referencia']],
                [
                    'id_usuario' => $paciente->id_usuario,
                    'id_cita' => $p['cita']->id_cita,
                    'monto' => $p['monto'],
                    'metodo_pago' => $p['metodo_pago'],
                    'estado' => $p['estado'],
                    'fecha_pago' => now()->subDays($p['dias']),
                ]
            );
        }

        // 6. Notificaciones para los 3 roles
        $notificaciones = [
            ['id_usuario' => $paciente->id_usuario, 'titulo' => 'Cita confirmada con Dra. Laura Gómez', 'mensaje' => 'Tu sesión de seguimiento está confirmada para dentro de 2 días a las 10:00.', 'tipo' => 'cita'],
            ['id_usuario' => $paciente->id_usuario, 'titulo' => 'Nuevo documento clínico disponible', 'mensaje' => 'Se adjuntó el Informe de Evolución Clínica a tu historial.', 'tipo' => 'sistema'],
            ['id_usuario' => $paciente->id_usuario, 'titulo' => 'Pago PSE-100005 en validación', 'mensaje' => 'Tu pago por $125.000 está siendo verificado por administración.', 'tipo' => 'pago'],
            ['id_usuario' => $usuarioPsicologo->id_usuario, 'titulo' => 'Nueva cita programada', 'mensaje' => 'Sofía Ramírez agendó una revisión de metas personales.', 'tipo' => 'cita'],
            ['id_usuario' => $usuarioPsicologo->id_usuario, 'titulo' => 'Perfil profesional verificado', 'mensaje' => 'Tu tarjeta profesional TP-100200 está activa en el buscador público.', 'tipo' => 'sistema'],
            ['id_usuario' => $admin->id_usuario, 'titulo' => 'Pago pendiente de auditoría', 'mensaje' => 'El pago PSE-100005 requiere revisión en la pestaña Pagos.', 'tipo' => 'pago'],
        ];

        foreach ($notificaciones as $n) {
            Notificacion::firstOrCreate(
                ['id_usuario' => $n['id_usuario'], 'titulo' => $n['titulo']],
                ['mensaje' => $n['mensaje'], 'tipo' => $n['tipo'], 'leida' => 0, 'fecha_envio' => now()]
            );
        }

        // 7. Registro de Asistente IA activo para el Paciente
        Ia::firstOrCreate(
            ['id_usuario' => $paciente->id_usuario],
            ['estado' => 'activo', 'fecha_activacion' => now()->subDays(15)]
        );
    }

    /**
     * Elimina cuentas de prueba anteriores de @oasismind.com distintas a las 3 principales.
     */
    private function limpiarDemoAnterior(): void
    {
        $usuariosExtra = Usuario::where('correo', 'like', '%@oasismind.com')
            ->whereNotIn('correo', self::CORREOS_PRINCIPALES)
            ->get();

        if ($usuariosExtra->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($usuariosExtra): void {
            $userIds = $usuariosExtra->pluck('id_usuario');
            $psicoIds = Psicologo::whereIn('id_usuario', $userIds)->pluck('id_psicologo');

            $citaIds = Cita::query()
                ->whereIn('id_usuario', $userIds)
                ->when($psicoIds->isNotEmpty(), fn ($q) => $q->orWhereIn('id_psicologo', $psicoIds))
                ->pluck('id_cita');

            if ($citaIds->isNotEmpty()) {
                Pago::whereIn('id_usuario', $userIds)->orWhereIn('id_cita', $citaIds)->delete();
                Cita::whereIn('id_cita', $citaIds)->delete();
            } else {
                Pago::whereIn('id_usuario', $userIds)->delete();
            }

            Usuario::whereIn('id_usuario', $userIds)->delete();
        });
    }
}
