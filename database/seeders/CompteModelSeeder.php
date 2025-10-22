<?php

namespace Database\Seeders;

use App\Models\ClientModel;
use App\Models\CompteModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompteModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer tous les clients existants
        $clients = ClientModel::all();

        // Créer 2-3 comptes par client
        foreach ($clients as $client) {
            $nombreComptes = fake()->numberBetween(1, 3);

            for ($i = 0; $i < $nombreComptes; $i++) {
                CompteModel::factory()->create([
                    'client_id' => $client->id
                ]);
            }
        }

        // Créer également quelques comptes indépendants pour les tests
        CompteModel::factory()->count(5)->create();
    }
}
