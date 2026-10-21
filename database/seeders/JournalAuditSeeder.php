<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JournalAuditSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('utilisateurs')->where('login', 'admin-demo')->value('id_user');

        DB::table('journal_audits')->updateOrInsert(
            ['action' => 'initialisation_demo', 'table_cible' => 'annee_scolaires', 'id_cible' => DB::table('annee_scolaires')->where('libelle', '2025-2026')->value('id_annee')],
            [
                'id_user' => $userId,
                'details' => 'Initialisation des donnees de demonstration',
                'date_action' => '2025-09-01 08:00:00',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
