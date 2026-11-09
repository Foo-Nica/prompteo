<?php

namespace Database\Factories;

use App\Models\Prompt;
use App\Support\TextNormalizer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prompt>
 */
class PromptFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titre = 'Portrait '.fake()->word();
        $texte = 'SUJET : [description de la personne], tenue [tenue], fond [couleur de fond]';

        return [
            'code' => 'PP-'.fake()->unique()->numerify('####'),
            'type' => 'complet',
            'categorie' => 'Images - Shooting photo',
            'partie' => "PARTIE III : CRÉATION D'IMAGES IA PROFESSIONNELLES",
            'chapitre' => 'Chapitre 14 : Shooting photo professionnel avec l\'IA',
            'section' => 'Portraits',
            'renvoi_chapitre' => null,
            'titre' => $titre,
            'outils' => 'Midjourney',
            'texte' => $texte,
            'crochets' => ['description de la personne', 'tenue', 'couleur de fond'],
            'a_joindre' => [],
            'a_joindre_conseille' => ['Photo de la personne (pour garder tes traits)'],
            'conseils' => null,
            'search_text' => TextNormalizer::normalize($titre.' '.$texte),
        ];
    }
}
