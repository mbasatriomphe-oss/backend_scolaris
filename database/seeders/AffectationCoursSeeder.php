<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AffectationCoursSeeder extends Seeder
{
    public function run(): void
    {
        $classeId = DB::table('classes')->where('libelle', '5eme secondaire Scientifique A')->value('id_classe');
        $enseignantId = DB::table('enseignants')->where('matricule', 'ENS-0001')->value('id_enseignant');

        foreach (['SEC-001', 'SEC-002'] as $code) {
            $coursId = DB::table('cours')->where('code', $code)->value('id_cours');

            DB::table('affectation_cours')->updateOrInsert(
                ['id_cours' => $coursId, 'id_classe' => $classeId],
                ['id_enseignant' => $enseignantId, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
