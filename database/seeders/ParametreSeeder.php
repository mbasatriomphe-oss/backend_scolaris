<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParametreSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['cle' => 'nom_etablissement', 'valeur' => 'Ecole de demonstration', 'description' => 'Nom de l’etablissement scolaire'],
            ['cle' => 'devise', 'valeur' => 'CDF', 'description' => 'Devise des montants enregistres'],
            ['cle' => 'bareme_defaut', 'valeur' => '20', 'description' => 'Bareme maximal par defaut'],
        ] as $parametre) {
            DB::table('parametres')->updateOrInsert(
                ['cle' => $parametre['cle']],
                [...$parametre, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
