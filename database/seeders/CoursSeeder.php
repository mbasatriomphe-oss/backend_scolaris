<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoursSeeder extends Seeder
{
    public function run(): void
    {
        $cycles = [
            ['code' => 'MAT-001', 'intitule' => 'Eveil et langage', 'cycle' => 'Maternelle', 'coefficient' => 1],
            ['code' => 'PRI-001', 'intitule' => 'Mathematiques', 'cycle' => 'Primaire', 'coefficient' => 3],
            ['code' => 'SEC-001', 'intitule' => 'Mathematiques', 'cycle' => 'Secondaire', 'coefficient' => 4],
            ['code' => 'SEC-002', 'intitule' => 'Francais', 'cycle' => 'Secondaire', 'coefficient' => 3],
        ];

        foreach ($cycles as $cours) {
            $cycleId = DB::table('cycles')->where('libelle', $cours['cycle'])->value('id_cycle');

            DB::table('cours')->updateOrInsert(
                ['code' => $cours['code']],
                [
                    'intitule' => $cours['intitule'],
                    'coefficient' => $cours['coefficient'],
                    'id_cycle' => $cycleId,
                    'actif' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
