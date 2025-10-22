<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CompteModel>
 */
class CompteModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "client_id" => \App\Models\ClientModel::factory(),
            "numero_compte" => fake()->unique()->numerify('##########'),
            "type" => fake()->randomElement(['cheque', 'epargne']),
            "statut" => fake()->randomElement(['actif', 'inactif', 'bloque']),
            "solde" => fake()->randomFloat(2, 0, 1000000)
        ];
    }
}
