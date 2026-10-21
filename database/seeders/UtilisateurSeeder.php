<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        $enseignantId = DB::table('enseignants')->where('matricule', 'ENS-0001')->value('id_enseignant');

        foreach ([
            ['login' => 'admin-demo', 'nom_complet' => 'Administrateur Demo', 'role' => 'admin', 'id_enseignant' => null],
            ['login' => 'comptable-demo', 'nom_complet' => 'Comptable Demo', 'role' => 'comptable', 'id_enseignant' => null],
            ['login' => 'enseignant-demo', 'nom_complet' => 'Patrick Ilunga', 'role' => 'enseignant', 'id_enseignant' => $enseignantId],
        ] as $utilisateur) {
            DB::table('utilisateurs')->updateOrInsert(
                ['login' => $utilisateur['login']],
                [
                    ...$utilisateur,
                    'mot_de_passe_hash' => Hash::make('password'),
                    'actif' => true,
                    'derniere_connexion' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
