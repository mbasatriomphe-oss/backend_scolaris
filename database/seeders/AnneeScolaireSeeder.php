<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnneeScolaireSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('annee_scolaires')->updateOrInsert(
            ['libelle' => '2025-2026'],
            ['date_debut' => '2025-09-01', 'date_fin' => '2026-07-31', 'etat' => 'ouverte', 'updated_at' => now(), 'created_at' => now()]
        );
    }
}
