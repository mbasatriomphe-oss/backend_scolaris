<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnseignantSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('enseignants')->updateOrInsert(
            ['matricule' => 'ENS-0001'],
            [
                'nom' => 'Ilunga',
                'postnom' => 'Mwamba',
                'prenom' => 'Patrick',
                'sexe' => 'M',
                'telephone' => '+243000000002',
                'email' => 'patrick.ilunga@example.test',
                'adresse' => 'Kinshasa',
                'actif' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
