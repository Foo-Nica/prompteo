<?php

namespace App\Services;

use App\Models\Prompt;
use App\Models\Shortcut;
use Illuminate\Support\Collection;

class Recommendations
{
    /**
     * Tool advised for a prompt (IA Secrètes and the tools named in the book).
     *
     * @return array{nom: string, why: string, source: string}
     */
    public function tool(Prompt $prompt): array
    {
        return $this->forCategory($prompt->categorie)['tool'];
    }

    /**
     * Commands from Tous les Codes Secrets that go with the prompt.
     *
     * @return Collection<int, Shortcut>
     */
    public function shortcuts(Prompt $prompt): Collection
    {
        $codes = $this->forCategory($prompt->categorie)['shortcuts'];

        return Shortcut::query()
            ->whereIn('commande', $codes)
            ->get()
            ->sortBy(fn (Shortcut $shortcut): int|false => array_search($shortcut->commande, $codes, true))
            ->values();
    }

    /**
     * Step-by-step advice: the prompt's own when written, else the category default.
     *
     * @return list<string>
     */
    public function advice(Prompt $prompt): array
    {
        if (filled($prompt->conseils)) {
            return array_values(array_filter(array_map('trim', preg_split('/\R/', $prompt->conseils) ?: [])));
        }

        $advice = config('prompteo.advice');
        foreach ($this->categoryKeys($prompt->categorie) as $key) {
            if (isset($advice[$key])) {
                return $advice[$key];
            }
        }

        return $advice['default'];
    }

    /**
     * Files the client must or should attach with the prompt.
     *
     * @return array{required: list<string>, advised: list<string>}
     */
    public function attachments(Prompt $prompt): array
    {
        return [
            'required' => $prompt->a_joindre ?? [],
            'advised' => $prompt->a_joindre_conseille ?? [],
        ];
    }

    /**
     * @return array{tool: array{nom: string, why: string, source: string}, shortcuts: list<string>}
     */
    private function forCategory(string $categorie): array
    {
        $table = config('prompteo.recommendations');
        foreach ($this->categoryKeys($categorie) as $key) {
            if (isset($table[$key])) {
                return $table[$key];
            }
        }

        return $table['default'];
    }

    /**
     * "Images - Logos" is looked up first as is, then as "Images".
     *
     * @return list<string>
     */
    private function categoryKeys(string $categorie): array
    {
        $keys = [$categorie];
        if (str_contains($categorie, ' - ')) {
            $keys[] = explode(' - ', $categorie, 2)[0];
        }

        return $keys;
    }
}
