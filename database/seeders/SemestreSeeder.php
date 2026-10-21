<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SemestreSeeder extends Seeder
{
    public function run(): void
    {
        $anneeId = DB::table('annee_scolaires')->where('libelle', '2025-2026')->value('id_annee');

        foreach ([
            ['libelle' => 'Premier semestre', 'ordre' => 1],
            ['libelle' => 'Deuxieme semestre', 'ordre' => 2],
        ] as $semestre) {
            DB::table('semestres')->updateOrInsert(
                ['id_annee' => $anneeId, 'ordre' => $semestre['ordre']],
                [...$semestre, 'id_annee' => $anneeId, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
