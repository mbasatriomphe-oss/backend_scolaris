<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClasseSeeder extends Seeder
{
    public function run(): void
    {
        $anneeId = DB::table('annee_scolaires')->where('libelle', '2025-2026')->value('id_annee');
        $primaireId = DB::table('niveaux')->where('libelle', '6eme primaire')->value('id_niveau');
        $secondaireId = DB::table('niveaux')->where('libelle', '5eme secondaire')->value('id_niveau');
        $optionId = DB::table('options')->where('libelle', 'Scientifique')->value('id_option');

        foreach ([
            ['libelle' => '6eme primaire A', 'id_niveau' => $primaireId, 'id_option' => null, 'montant_frais_annuel' => 2500000, 'capacite' => 40],
            ['libelle' => '5eme secondaire Scientifique A', 'id_niveau' => $secondaireId, 'id_option' => $optionId, 'montant_frais_annuel' => 4000000, 'capacite' => 35],
        ] as $classe) {
            DB::table('classes')->updateOrInsert(
                ['id_annee' => $anneeId, 'libelle' => $classe['libelle']],
                [...$classe, 'id_annee' => $anneeId, 'actif' => true, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
