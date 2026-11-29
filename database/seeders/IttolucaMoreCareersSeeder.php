<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Models\Career;
use App\Models\Subject;
use App\Models\Unit;
use App\Models\Topic;
use App\Models\Question;
use App\Models\Option;

class IttolucaMoreCareersSeeder extends Seeder
{
    public function run(): void
    {
        $escuela = School::where('code', 'TEC')->first();

        if (!$escuela) {
            return;
        }

        // ==========================================
        // CARRERA 1: INGENIERÍA INDUSTRIAL
        // ==========================================
        $carreraIndustrial = Career::firstOrCreate([
            'name' => 'Ingeniería Industrial',
            'school_id' => $escuela->id
        ]);

        // Materia: Cálculo Diferencial (1er Semestre)
        $calculoInd = Subject::create([
            'name' => 'Cálculo Diferencial',
            'description' => 'Estudio del cambio y límites aplicados a la ingeniería.',
            'school_id' => $escuela->id,
        ]);
        $calculoInd->careers()->attach($carreraIndustrial->id, ['semester' => 1]);

        $u1 = Unit::create([
            'subject_id' => $calculoInd->id,
            'name' => 'Unidad 1: Números Reales',
            'order' => 1,
        ]);
        $t1 = Topic::create([
            'unit_id' => $u1->id,
            'name' => 'Tema 1: Axiomas de los Números Reales',
            'order' => 1,
            'points_reward' => 20,
        ]);
        $q1 = Question::create(['topic_id' => $t1->id, 'question_text' => '¿Qué propiedad establece que a + b = b + a?']);
        Option::create(['question_id' => $q1->id, 'option_text' => 'Propiedad Conmutativa', 'is_correct' => true]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'Propiedad Asociativa', 'is_correct' => false]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'Propiedad Distributiva', 'is_correct' => false]);

        // Materia: Taller de Ética (1er Semestre)
        $eticaInd = Subject::create([
            'name' => 'Taller de Ética',
            'description' => 'Reflexión sobre la conducta moral en el ejercicio profesional.',
            'school_id' => $escuela->id,
        ]);
        $eticaInd->careers()->attach($carreraIndustrial->id, ['semester' => 1]);
        $u2 = Unit::create(['subject_id' => $eticaInd->id, 'name' => 'Unidad 1: La Ética', 'order' => 1]);
        $t2 = Topic::create(['unit_id' => $u2->id, 'name' => 'Tema 1: Concepto de Ética', 'order' => 1, 'points_reward' => 20]);
        $q2 = Question::create(['topic_id' => $t2->id, 'question_text' => '¿La ética es una ciencia?']);
        Option::create(['question_id' => $q2->id, 'option_text' => 'Sí, es una ciencia normativa', 'is_correct' => true]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'No, es un arte', 'is_correct' => false]);


        // ==========================================
        // CARRERA 2: INGENIERÍA EN GESTIÓN EMPRESARIAL
        // ==========================================
        $carreraGestion = Career::firstOrCreate([
            'name' => 'Ingeniería en Gestión Empresarial',
            'school_id' => $escuela->id
        ]);

        // Materia: Fundamentos de Investigación (1er Semestre)
        $investigacion = Subject::create([
            'name' => 'Fundamentos de Investigación',
            'description' => 'Metodología para la búsqueda y análisis de información científica.',
            'school_id' => $escuela->id,
        ]);
        $investigacion->careers()->attach($carreraGestion->id, ['semester' => 1]);
        $u3 = Unit::create(['subject_id' => $investigacion->id, 'name' => 'Unidad 1: La Investigación', 'order' => 1]);
        $t3 = Topic::create(['unit_id' => $u3->id, 'name' => 'Tema 1: Tipos de Investigación', 'order' => 1, 'points_reward' => 20]);
        $q3 = Question::create(['topic_id' => $t3->id, 'question_text' => '¿Qué tipo de investigación busca resolver problemas prácticos?']);
        Option::create(['question_id' => $q3->id, 'option_text' => 'Investigación Aplicada', 'is_correct' => true]);
        Option::create(['question_id' => $q3->id, 'option_text' => 'Investigación Pura', 'is_correct' => false]);

        // Materia: Fundamentos de Gestión Empresarial (1er Semestre)
        $gestion = Subject::create([
            'name' => 'Fundamentos de Gestión Empresarial',
            'description' => 'Principios de administración y organización de empresas.',
            'school_id' => $escuela->id,
        ]);
        $gestion->careers()->attach($carreraGestion->id, ['semester' => 1]);
        $u4 = Unit::create(['subject_id' => $gestion->id, 'name' => 'Unidad 1: Introducción a la Gestión', 'order' => 1]);
        $t4 = Topic::create(['unit_id' => $u4->id, 'name' => 'Tema 1: Concepto de Empresa', 'order' => 1, 'points_reward' => 20]);
        $q4 = Question::create(['topic_id' => $t4->id, 'question_text' => '¿Cuál es un recurso fundamental de la empresa?']);
        Option::create(['question_id' => $q4->id, 'option_text' => 'El Recurso Humano', 'is_correct' => true]);
        Option::create(['question_id' => $q4->id, 'option_text' => 'El Clima', 'is_correct' => false]);


        // ==========================================
        // CARRERA 3: INGENIERÍA MECATRÓNICA
        // ==========================================
        $carreraMecatronica = Career::firstOrCreate([
            'name' => 'Ingeniería Mecatrónica',
            'school_id' => $escuela->id
        ]);

        // Materia: Dibujo Asistido por Computadora (1er Semestre)
        $dibujo = Subject::create([
            'name' => 'Dibujo Asistido por Computadora',
            'description' => 'Uso de software CAD para la representación de piezas mecánicas.',
            'school_id' => $escuela->id,
        ]);
        $dibujo->careers()->attach($carreraMecatronica->id, ['semester' => 1]);
        $u5 = Unit::create(['subject_id' => $dibujo->id, 'name' => 'Unidad 1: Introducción al CAD', 'order' => 1]);
        $t5 = Topic::create(['unit_id' => $u5->id, 'name' => 'Tema 1: Interfaz del Software CAD', 'order' => 1, 'points_reward' => 20]);
        $q5 = Question::create(['topic_id' => $t5->id, 'question_text' => '¿Qué significa CAD?']);
        Option::create(['question_id' => $q5->id, 'option_text' => 'Diseño Asistido por Computadora', 'is_correct' => true]);
        Option::create(['question_id' => $q5->id, 'option_text' => 'Cálculo Automático Digital', 'is_correct' => false]);

        // Materia: Programación Básica (1er Semestre)
        $progBasica = Subject::create([
            'name' => 'Programación Básica',
            'description' => 'Fundamentos de lógica y lenguajes de programación.',
            'school_id' => $escuela->id,
        ]);
        $progBasica->careers()->attach($carreraMecatronica->id, ['semester' => 1]);
        $u6 = Unit::create(['subject_id' => $progBasica->id, 'name' => 'Unidad 1: Algoritmos', 'order' => 1]);
        $t6 = Topic::create(['unit_id' => $u6->id, 'name' => 'Tema 1: Variables y Tipos de Datos', 'order' => 1, 'points_reward' => 20]);
        $q6 = Question::create(['topic_id' => $t6->id, 'question_text' => '¿Cuál es un tipo de dato entero?']);
        Option::create(['question_id' => $q6->id, 'option_text' => 'int', 'is_correct' => true]);
        Option::create(['question_id' => $q6->id, 'option_text' => 'string', 'is_correct' => false]);
    }
}