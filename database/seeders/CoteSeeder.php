<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoteSeeder extends Seeder
{
    public function run(): void
    {
        $eleveId = DB::table('eleves')->where('matricule', 'EL-2025-0001')->value('id_eleve');
        $periodeId = DB::table('periodes')->where('libelle', 'Premiere periode')->value('id_periode');
        $userId = DB::table('utilisateurs')->where('login', 'enseignant-demo')->value('id_user');
        $affectationId = DB::table('affectation_cours')
            ->join('cours', 'cours.id_cours', '=', 'affectation_cours.id_cours')
            ->where('cours.code', 'SEC-001')
            ->value('affectation_cours.id_affectation');

        DB::table('cotes')->updateOrInsert(
            ['id_affectation' => $affectationId, 'id_periode' => $periodeId, 'id_eleve' => $eleveId],
            [
                'valeur' => 16,
                'date_saisie' => '2025-10-15 10:00:00',
                'id_user_saisie' => $userId,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
