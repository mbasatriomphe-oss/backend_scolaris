<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $eleveId = DB::table('eleves')->where('matricule', 'EL-2025-0001')->value('id_eleve');
        $anneeId = DB::table('annee_scolaires')->where('libelle', '2025-2026')->value('id_annee');
        $classeId = DB::table('classes')->where('libelle', '5eme secondaire Scientifique A')->value('id_classe');

        DB::table('inscriptions')->updateOrInsert(
            ['id_eleve' => $eleveId, 'id_annee' => $anneeId],
            [
                'id_classe' => $classeId,
                'date_inscription' => '2025-09-01',
                'statut' => 'actif',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
