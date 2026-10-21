<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FraisScolaireSeeder extends Seeder
{
    public function run(): void
    {
        $semestreId = DB::table('semestres')
            ->where('id_annee', DB::table('annee_scolaires')->where('libelle', '2025-2026')->value('id_annee'))
            ->where('ordre', 1)
            ->value('id_semestre');

        foreach (DB::table('classes')->where('id_annee', DB::table('annee_scolaires')->where('libelle', '2025-2026')->value('id_annee'))->get(['id_classe', 'montant_frais_annuel']) as $classe) {
            DB::table('frais_scolaires')->updateOrInsert(
                ['id_classe' => $classe->id_classe, 'id_semestre' => $semestreId],
                [
                    'montant_du' => (int) ($classe->montant_frais_annuel / 2),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
