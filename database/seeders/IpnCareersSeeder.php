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

class IpnCareersSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buscamos la escuela del IPN (ID 2)
        $escuela = School::where('code', 'IPN')->first();

        if (!$escuela) {
            return;
        }

        // ==========================================
        // CARRERA 1: INGENIERÍA EN SISTEMAS COMPUTACIONALES
        // ==========================================
        $carreraSistemas = Career::create([
            'name' => 'Ingeniería en Sistemas Computacionales',
            'school_id' => $escuela->id
        ]);

        $materiaProg = Subject::create([
            'name' => 'Fundamentos de Programación',
            'description' => 'Lógica de programación y algoritmos básicos.',
            'school_id' => $escuela->id,
        ]);
        $materiaProg->careers()->attach($carreraSistemas->id, ['semester' => 1]);

        $u1 = Unit::create(['subject_id' => $materiaProg->id, 'name' => 'Unidad 1: Algoritmos', 'order' => 1]);
        $t1 = Topic::create(['unit_id' => $u1->id, 'name' => 'Tema 1: Introducción', 'order' => 1, 'points_reward' => 20]);
        $q1 = Question::create(['topic_id' => $t1->id, 'question_text' => '¿Qué es un algoritmo?']);
        Option::create(['question_id' => $q1->id, 'option_text' => 'Pasos para resolver un problema', 'is_correct' => true]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'Un lenguaje', 'is_correct' => false]);


        // ==========================================
        // CARRERA 2: INGENIERÍA EN INTELIGENCIA ARTIFICIAL
        // ==========================================
        $carreraIA = Career::create([
            'name' => 'Ingeniería en Inteligencia Artificial',
            'school_id' => $escuela->id
        ]);

        $materiaIA = Subject::create([
            'name' => 'Introducción a la Inteligencia Artificial',
            'description' => 'Conceptos básicos de IA y agentes inteligentes.',
            'school_id' => $escuela->id,
        ]);
        $materiaIA->careers()->attach($carreraIA->id, ['semester' => 1]);

        $u2 = Unit::create(['subject_id' => $materiaIA->id, 'name' => 'Unidad 1: Historia de la IA', 'order' => 1]);
        $t2 = Topic::create(['unit_id' => $u2->id, 'name' => 'Tema 1: Test de Turing', 'order' => 1, 'points_reward' => 20]);
        $q2 = Question::create(['topic_id' => $t2->id, 'question_text' => '¿Quién propuso el Test de Turing?']);
        Option::create(['question_id' => $q2->id, 'option_text' => 'Alan Turing', 'is_correct' => true]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'John McCarthy', 'is_correct' => false]);


        // ==========================================
        // CARRERA 3: INGENIERÍA MECATRÓNICA
        // ==========================================
        $carreraMecatronica = Career::create([
            'name' => 'Ingeniería Mecatrónica',
            'school_id' => $escuela->id
        ]);

        $materiaMec = Subject::create([
            'name' => 'Fundamentos de Mecatrónica',
            'description' => 'Introducción a la integración de mecánica, electrónica y control.',
            'school_id' => $escuela->id,
        ]);
        $materiaMec->careers()->attach($carreraMecatronica->id, ['semester' => 1]);

        $u3 = Unit::create(['subject_id' => $materiaMec->id, 'name' => 'Unidad 1: Conceptos Básicos', 'order' => 1]);
        $t3 = Topic::create(['unit_id' => $u3->id, 'name' => 'Tema 1: ¿Qué es la Mecatrónica?', 'order' => 1, 'points_reward' => 20]);
        $q3 = Question::create(['topic_id' => $t3->id, 'question_text' => '¿Qué disciplinas integra la mecatrónica?']);
        Option::create(['question_id' => $q3->id, 'option_text' => 'Mecánica, electrónica y control', 'is_correct' => true]);
        Option::create(['question_id' => $q3->id, 'option_text' => 'Solo mecánica', 'is_correct' => false]);
    }
}