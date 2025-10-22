<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ClientModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "nom_complet"=>fake()->name() ,
            "adresse"=>fake()->address() ,
            "cni"=>fake()->unique()->numerify("#####"),
            "telephone"=>fake()->phoneNumber(),
            "email"=>fake()->unique()->safeEmail()
        ];
    }
}
