<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NiveauSeeder extends Seeder
{
    public function run(): void
    {
        $niveaux = [
            'Maternelle' => ['Petite section', 'Moyenne section', 'Grande section'],
            'Primaire' => ['1ere primaire', '2eme primaire', '3eme primaire', '4eme primaire', '5eme primaire', '6eme primaire'],
            'Secondaire' => ['1ere secondaire', '2eme secondaire', '3eme secondaire', '4eme secondaire', '5eme secondaire', '6eme secondaire'],
        ];

        foreach ($niveaux as $cycle => $libelles) {
            $cycleId = DB::table('cycles')->where('libelle', $cycle)->value('id_cycle');

            foreach ($libelles as $index => $libelle) {
                DB::table('niveaux')->updateOrInsert(
                    ['id_cycle' => $cycleId, 'ordre' => $index + 1],
                    [
                        'libelle' => $libelle,
                        'necessite_option' => $cycle === 'Secondaire' && $index >= 4,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
