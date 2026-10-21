<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaiementSeeder extends Seeder
{
    public function run(): void
    {
        $inscriptionId = DB::table('inscriptions')
            ->where('id_eleve', DB::table('eleves')->where('matricule', 'EL-2025-0001')->value('id_eleve'))
            ->value('id_inscription');
        $fraisId = DB::table('frais_scolaires')
            ->where('id_classe', DB::table('inscriptions')->where('id_inscription', $inscriptionId)->value('id_classe'))
            ->value('id_frais');
        $comptableId = DB::table('utilisateurs')->where('login', 'comptable-demo')->value('id_user');

        DB::table('paiements')->updateOrInsert(
            ['reference_recu' => 'REC-2025-0001'],
            [
                'id_inscription' => $inscriptionId,
                'id_frais' => $fraisId,
                'montant' => 1000000,
                'date_paiement' => '2025-09-05',
                'mode_paiement' => 'espece',
                'observation' => 'Paiement partiel des frais du premier semestre',
                'id_user_comptable' => $comptableId,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
