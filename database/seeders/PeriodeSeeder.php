<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeriodeSeeder extends Seeder
{
    public function run(): void
    {
        $semestreId = DB::table('semestres')
            ->where('id_annee', DB::table('annee_scolaires')->where('libelle', '2025-2026')->value('id_annee'))
            ->where('ordre', 1)
            ->value('id_semestre');

        foreach ([
            ['libelle' => 'Premiere periode', 'type' => 'periode', 'ordre' => 1],
            ['libelle' => 'Deuxieme periode', 'type' => 'periode', 'ordre' => 2],
            ['libelle' => 'Examen du premier semestre', 'type' => 'examen', 'ordre' => 3],
        ] as $periode) {
            DB::table('periodes')->updateOrInsert(
                ['id_semestre' => $semestreId, 'ordre' => $periode['ordre']],
                [...$periode, 'id_semestre' => $semestreId, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
