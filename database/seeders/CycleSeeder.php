<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CycleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Maternelle', 'Primaire', 'Secondaire'] as $libelle) {
            DB::table('cycles')->updateOrInsert(
                ['libelle' => $libelle],
                ['updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
