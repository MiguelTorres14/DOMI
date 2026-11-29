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
use App\Models\User;
use App\Models\TopicProgress;

class IttolucaContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buscamos (o creamos) la escuela ITToluca
        $escuela = School::firstOrCreate(
            ['code' => 'TEC'],
            ['name' => 'Tecnológico de Toluca']
        );

        // 2. Creamos la carrera y la asociamos a la escuela
        $carreraSistemas = Career::firstOrCreate(
            ['name' => 'Ingeniería en Sistemas Computacionales', 'school_id' => $escuela->id]
        );

        // 3. Creamos la Materia 1 y la asociamos a la carrera (Semestre 1)
        $prog = Subject::create([
            'name' => 'Fundamentos de Programación',
            'description' => 'Introducción a la lógica de programación, algoritmos y estructuras básicas.',
            'school_id' => $escuela->id,
        ]);
        $prog->careers()->attach($carreraSistemas->id, ['semester' => 1]);

        // 4. Unidad y Temas de Prog
        $unidad1 = Unit::create([
            'subject_id' => $prog->id,
            'name' => 'Unidad 1: Algoritmos y Pseudocódigo',
            'order' => 1,
        ]);

        $tema1 = Topic::create([
            'unit_id' => $unidad1->id,
            'name' => 'Tema 1: ¿Qué es un Algoritmo?',
            'order' => 1,
            'points_reward' => 20,
        ]);

        $tema2 = Topic::create([
            'unit_id' => $unidad1->id,
            'name' => 'Tema 2: Diagramas de Flujo',
            'order' => 2,
            'points_reward' => 20,
        ]);

        // Preguntas Tema 1
        $q1 = Question::create([
            'topic_id' => $tema1->id,
            'question_text' => '¿Qué es un algoritmo?',
        ]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'Una secuencia de pasos ordenados para resolver un problema', 'is_correct' => true]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'Un lenguaje de programación', 'is_correct' => false]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'Una base de datos', 'is_correct' => false]);

        $q2 = Question::create([
            'topic_id' => $tema1->id,
            'question_text' => '¿Cuál de estos NO es un tipo de dato básico?',
        ]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'Entero (Integer)', 'is_correct' => false]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'Cadena (String)', 'is_correct' => false]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'Algoritmo', 'is_correct' => true]);

        // Preguntas Tema 2
        $q3 = Question::create([
            'topic_id' => $tema2->id,
            'question_text' => '¿Qué símbolo se usa en un diagrama de flujo para representar una decisión?',
        ]);
        Option::create(['question_id' => $q3->id, 'option_text' => 'Rectángulo', 'is_correct' => false]);
        Option::create(['question_id' => $q3->id, 'option_text' => 'Rombo', 'is_correct' => true]);
        Option::create(['question_id' => $q3->id, 'option_text' => 'Óvalo', 'is_correct' => false]);


        // --- SEGUNDA MATERIA ---
        $discretas = Subject::create([
            'name' => 'Matemáticas Discretas',
            'description' => 'Lógica matemática, conjuntos, relaciones y grafos aplicados a la computación.',
            'school_id' => $escuela->id,
        ]);
        $discretas->careers()->attach($carreraSistemas->id, ['semester' => 1]);

        $ud1 = Unit::create([
            'subject_id' => $discretas->id,
            'name' => 'Unidad 1: Sistemas Numéricos',
            'order' => 1,
        ]);

        $temaD1 = Topic::create([
            'unit_id' => $ud1->id,
            'name' => 'Tema 1: Conversiones entre Sistemas Numéricos',
            'order' => 1,
            'points_reward' => 20,
        ]);

        $qd1 = Question::create([
            'topic_id' => $temaD1->id,
            'question_text' => '¿Cuál es la representación binaria del número decimal 5?',
        ]);
        Option::create(['question_id' => $qd1->id, 'option_text' => '101', 'is_correct' => true]);
        Option::create(['question_id' => $qd1->id, 'option_text' => '110', 'is_correct' => false]);
        Option::create(['question_id' => $qd1->id, 'option_text' => '111', 'is_correct' => false]);

        $qd2 = Question::create([
            'topic_id' => $temaD1->id,
            'question_text' => 'El sistema hexadecimal utiliza base...',
        ]);
        Option::create(['question_id' => $qd2->id, 'option_text' => '2', 'is_correct' => false]);
        Option::create(['question_id' => $qd2->id, 'option_text' => '8', 'is_correct' => false]);
        Option::create(['question_id' => $qd2->id, 'option_text' => '16', 'is_correct' => true]);

        $ud2 = Unit::create([
            'subject_id' => $discretas->id,
            'name' => 'Unidad 2: Lógica Matemática',
            'order' => 2,
        ]);

        $temaD2 = Topic::create([
            'unit_id' => $ud2->id,
            'name' => 'Tema 1: Tablas de Verdad',
            'order' => 1,
            'points_reward' => 25,
        ]);

        $qd3 = Question::create([
            'topic_id' => $temaD2->id,
            'question_text' => 'En una tabla de verdad, ¿cuántas combinaciones posibles hay para 2 proposiciones (p y q)?',
        ]);
        Option::create(['question_id' => $qd3->id, 'option_text' => '2', 'is_correct' => false]);
        Option::create(['question_id' => $qd3->id, 'option_text' => '4', 'is_correct' => true]);
        Option::create(['question_id' => $qd3->id, 'option_text' => '8', 'is_correct' => false]);


        // =====================================================================
        // MAGIA: DESBLOQUEAR EL PRIMER TEMA PARA LOS ALUMNOS EXISTENTES
        // =====================================================================
        $alumnos = User::where('role', 'student')->get();
        $todasLasMaterias = Subject::where('school_id', $escuela->id)->get();

        foreach ($alumnos as $alumno) {
            foreach ($todasLasMaterias as $materia) {
                $primerTemaId = null;
                
                foreach ($materia->units as $unidad) {
                    $primerTema = $unidad->topics->first();
                    if ($primerTema) {
                        $primerTemaId = $primerTema->id;
                        break;
                    }
                }

                foreach ($materia->units as $unidad) {
                    foreach ($unidad->topics as $tema) {
                        $estadoInicial = ($tema->id === $primerTemaId) ? 'unlocked' : 'locked';

                        TopicProgress::firstOrCreate(
                            [
                                'user_id' => $alumno->id,
                                'topic_id' => $tema->id,
                            ],
                            [
                                'status' => $estadoInicial,
                                'stars' => 0,
                                'best_score' => 0
                            ]
                        );
                    }
                }
            }
        }
    }
}