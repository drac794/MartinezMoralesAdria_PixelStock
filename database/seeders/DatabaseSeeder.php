<?php

namespace Database\Seeders;

use App\Models\Producte;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@pixelstock.cat',
            'password' => 'password',
        ]);

        $this->call(CategoriaSeeder::class);

        Producte::factory(30)->create();
    }
}
