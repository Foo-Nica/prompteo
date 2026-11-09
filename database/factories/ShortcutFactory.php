<?php

namespace Database\Factories;

use App\Models\Shortcut;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shortcut>
 */
class ShortcutFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'CMD-'.fake()->unique()->numerify('###'),
            'commande' => '/'.fake()->unique()->word(),
            'description' => fake()->sentence(),
            'icone' => null,
            'partie' => 'Partie 1',
            'categorie' => 'Écriture',
            'plateforme' => 'ChatGPT',
            'usage' => 'texte',
        ];
    }
}
