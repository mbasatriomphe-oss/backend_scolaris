<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BaremeSeeder extends Seeder
{
    public function run(): void
    {
        $periodeId = DB::table('periodes')
            ->where('libelle', 'Premiere periode')
            ->value('id_periode');

        foreach (DB::table('affectation_cours')->get(['id_affectation']) as $affectation) {
            DB::table('baremes')->updateOrInsert(
                ['id_affectation' => $affectation->id_affectation, 'id_periode' => $periodeId],
                ['bareme_max' => 20, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
