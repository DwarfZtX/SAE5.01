<?php

namespace Database\Factories;

use App\Models\Annonce;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Annonce>
 */
class AnnonceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => fake()->sentence(3),
            'contenu' => fake()->sentence(12),
            'user_id' => User::factory(),
            'type'=>array_rand(["groupe","vente","hote"]),
            'statut'=>"active",
        ];
    }
}
