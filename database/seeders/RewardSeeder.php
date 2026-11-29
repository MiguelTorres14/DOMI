<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reward;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        Reward::create([
            'name' => 'Insignia de Estrella',
            'description' => 'Presume tu primera insignia de esfuerzo en tu perfil.',
            'cost_points' => 50,
            'stock' => 100,
            'type' => 'badge'
        ]);

        Reward::create([
            'name' => 'Insignia de Fuego',
            'description' => 'Demuestra que tienes una racha imparable.',
            'cost_points' => 80,
            'stock' => 50,
            'type' => 'badge'
        ]);
    }
}