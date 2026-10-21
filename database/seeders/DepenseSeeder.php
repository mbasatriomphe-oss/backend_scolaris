<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepenseSeeder extends Seeder
{
    public function run(): void
    {
        $anneeId = DB::table('annee_scolaires')->where('libelle', '2025-2026')->value('id_annee');
        $comptableId = DB::table('utilisateurs')->where('login', 'comptable-demo')->value('id_user');

        DB::table('depenses')->updateOrInsert(
            ['reference_piece' => 'DEP-2025-0001'],
            [
                'id_annee' => $anneeId,
                'libelle' => 'Achat de fournitures scolaires',
                'categorie' => 'Fournitures',
                'montant' => 250000,
                'date_depense' => '2025-09-10',
                'beneficiaire' => 'Papeterie centrale',
                'id_user_comptable' => $comptableId,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
