<?php

namespace Database\Seeders;

use App\Models\Especialidad;
use Illuminate\Database\Seeder;

class EspecialidadSeeder extends Seeder
{
    public function run(): void
    {
        $especialidades = [
            ['nombre' => 'Psicología Clínica', 'descripcion' => 'Evaluación, diagnóstico y tratamiento de trastornos emocionales y conductuales.'],
            ['nombre' => 'Psicología Educativa', 'descripcion' => 'Acompañamiento en procesos de aprendizaje, orientación vocacional y desarrollo escolar.'],
            ['nombre' => 'Psicología Organizacional', 'descripcion' => 'Bienestar laboral, manejo del estrés y desarrollo profesional.'],
            ['nombre' => 'Psicología Infantil', 'descripcion' => 'Atención emocional y conductual enfocada en niños y adolescentes.'],
        ];

        foreach ($especialidades as $especialidad) {
            Especialidad::updateOrCreate(
                ['nombre' => $especialidad['nombre']],
                ['descripcion' => $especialidad['descripcion']]
            );
        }
    }
}
