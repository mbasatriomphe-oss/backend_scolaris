<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EleveSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('eleves')->updateOrInsert(
            ['matricule' => 'EL-2025-0001'],
            [
                'nom' => 'Mbuyi',
                'postnom' => 'Kabeya',
                'prenom' => 'Amina',
                'sexe' => 'F',
                'date_naissance' => '2013-04-15',
                'lieu_naissance' => 'Kinshasa',
                'adresse' => 'Kinshasa',
                'telephone' => '+243000000001',
                'nom_tuteur' => 'Jean Kabeya',
                'actif' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
