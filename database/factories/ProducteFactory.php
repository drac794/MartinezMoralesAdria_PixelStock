<?php

namespace Database\Factories;

use App\Enums\Plataforma;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProducteFactory extends Factory
{
    public function definition(): array
    {
        $plataforma = fake()->randomElement(Plataforma::cases());

        return [
            'sku' => $plataforma->prefix() . '-' . fake()->unique()->numerify('####'),
            'nom' => fake()->words(3, true),
            'plataforma' => $plataforma,
            'preu_venda' => fake()->randomFloat(2, 10, 300),
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
        ];
    }
}
