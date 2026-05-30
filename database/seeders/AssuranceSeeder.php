<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssuranceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('assurances')->insert([
            'libelle' => 'Assurance 1',
            'montant' => 2000,
            'bonus' => 2,
            'type_assurance' => 1
        ]);
        DB::table('assurances')->insert([
            'libelle' => 'Assurance 2',
            'montant' => 2000,
            'bonus' => 1,
            'type_assurance' => 2
        ]);
        DB::table('assurances')->insert([
            'libelle' => 'Assurance 3',
            'montant' => 2000,
            'bonus' => 2,
            'type_assurance' => 3
        ]);
        DB::table('assurances')->insert([
            'libelle' => 'Assurance 4',
            'montant' => 2000,
            'bonus' => 3,
            'type_assurance' => 4
        ]);
     DB::table('assurances')->insert([
            'libelle' => 'Assurance 5',
            'montant' => 2000,
            'bonus' => 4,
            'type_assurance' => 5
        ]);
    }
}
