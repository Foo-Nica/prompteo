<?php

namespace Database\Seeders;

use App\Models\AiTool;
use App\Models\Prompt;
use App\Models\Shortcut;
use App\Support\TextNormalizer;
use Illuminate\Database\Seeder;

class EbooksSeeder extends Seeder
{
    /**
     * Import the 3 ebooks (Le Prompt Parfait, Codes Secrets, IA Secrètes) from database/data.
     */
    public function run(): void
    {
        foreach ($this->read('prompts.json') as $row) {
            Prompt::updateOrCreate(['code' => $row['id']], [
                'type' => $row['type'],
                'categorie' => $row['categorie'],
                'partie' => $row['partie'] ?: null,
                'chapitre' => $row['chapitre'] ?: null,
                'section' => $row['section'] ?: null,
                'renvoi_chapitre' => $row['renvoi_chapitre'] ?: null,
                'titre' => $row['titre'],
                'outils' => $row['outils'] ?: null,
                'texte' => $row['texte'],
                'crochets' => $row['crochets'],
                'a_joindre' => $row['a_joindre'],
                'a_joindre_conseille' => $row['a_joindre_conseille'],
                'search_text' => TextNormalizer::normalize(implode(' ', [
                    $row['titre'], $row['titre'], $row['categorie'], $row['section'], $row['texte'],
                ])),
            ]);
        }

        foreach ($this->read('commandes.json') as $row) {
            Shortcut::updateOrCreate(['code' => $row['id']], [
                'commande' => $row['commande'],
                'description' => $row['description'],
                'icone' => $row['icone'] ?: null,
                'partie' => $row['partie'],
                'categorie' => $row['categorie'],
                'plateforme' => $row['plateforme'],
                'usage' => $row['usage'],
            ]);
        }

        foreach ($this->read('outils_ia.json') as $row) {
            AiTool::updateOrCreate(['code' => $row['id']], [
                'nom' => $row['nom'],
                'accroche' => $row['accroche'] ?: null,
                'description' => $row['description'] ?: null,
                'points' => $row['points'],
                'domaine' => $row['domaine'],
            ]);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function read(string $file): array
    {
        return json_decode((string) file_get_contents(database_path('data/'.$file)), true, flags: JSON_THROW_ON_ERROR);
    }
}
