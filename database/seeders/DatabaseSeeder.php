<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password')]
        );

        $this->call([
            AnneeScolaireSeeder::class,
            SemestreSeeder::class,
            PeriodeSeeder::class,
            CycleSeeder::class,
            OptionSeeder::class,
            NiveauSeeder::class,
            ClasseSeeder::class,
            EleveSeeder::class,
            EnseignantSeeder::class,
            UtilisateurSeeder::class,
            CoursSeeder::class,
            AffectationCoursSeeder::class,
            BaremeSeeder::class,
            InscriptionSeeder::class,
            CoteSeeder::class,
            FraisScolaireSeeder::class,
            PaiementSeeder::class,
            DepenseSeeder::class,
            ParametreSeeder::class,
            JournalAuditSeeder::class,
        ]);
    }
}
