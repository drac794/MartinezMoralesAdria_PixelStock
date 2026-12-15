<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::create(['nom' => 'Consoles']);
        Categoria::create(['nom' => 'Videojocs']);
        Categoria::create(['nom' => 'Comandaments']);
        Categoria::create(['nom' => 'Accessoris']);
    }
}
