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
        Db::table('annonces')->insert([
            [
             'titre'=>'vente dune maison',
             'description'=>'une jolie maison',
             'type'=>'maison',
             'ville'=>'fes',
             'Superficie'=>120,
             'etat'=>'neuf',
             'prix'=>123567.59,
            ],
            [
             'titre'=>'superbe appartement',
             'description'=>'appartement moyen.............',
             'type'=>'appartement',
             'ville'=>'meknes',
             'Superficie'=>100,
             'etat'=>'ancien',
             'prix'=>590000.98,
            ],
            [
             'titre'=>'terrain au centre ville',
             'description'=>'je met en vente.......',
             'type'=>'terrain',
             'ville'=>'fes',
             'Superficie'=>220,
             'etat'=>'neuf',
             'prix'=>230000.23,
            ],
        ]);
    }
}
