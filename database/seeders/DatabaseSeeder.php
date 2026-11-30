<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Funció per executar els seeders de la base de dades.
     * Aquesta funció crida a diversos seeders específics per a poblar la base de dades amb dades inicials.
     */
    public function run(): void
    {
        $this->call([
            AutorSeeder::class,
            CategoriaSeeder::class,
            IdiomaSeeder::class,
            LlibreSeeder::class,
        ]);
    }
}
