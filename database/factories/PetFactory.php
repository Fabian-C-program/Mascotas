<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PetFactory extends Factory
{
    public function definition(): array
    {
        return 
        [
            'name' => fake()->firstName(),
            'species' =>fake()->randomElement
            (
                [
                    'perro',
                    'gato',
                    'loro',
                    'hámster',
                    'conejo'
                ]
            ),
            'age' => fake()->numberBetween(1, 15),
        ];
    }
}
