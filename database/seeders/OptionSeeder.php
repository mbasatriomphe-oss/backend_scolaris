<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OptionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Scientifique', 'Litteraire', 'Commerciale'] as $libelle) {
            DB::table('options')->updateOrInsert(
                ['libelle' => $libelle],
                ['actif' => true, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
