<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnnonceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('annonces')->insert([
            [
                'title' => 'Appartement moderne',
                'description' => 'Très bel appartement',
                'type' => 'Appartement',
                'ville' => 'Casablanca',
                'superficie' => 120,
                'neuf' => 1,
                'prix' => 900000
            ],
            [
                'title' => 'Villa luxe',
                'description' => 'Villa avec piscine',
                'type' => 'Villa',
                'ville' => 'Marrakech',
                'superficie' => 300,
                'neuf' => 0,
                'prix' => 2500000
            ]
        ]);
    }
}
