<?php

namespace App\Services;

use App\Models\Prompt;
use App\Support\TextNormalizer;
use Illuminate\Support\Collection;

class PromptSearch
{
    /**
     * Find the prompts of Le Prompt Parfait that best match a client request.
     *
     * Full chapter prompts are preferred; a condensed annex line is only kept
     * when no full prompt with a close title is already in the results.
     *
     * @return Collection<int, Prompt>
     */
    public function search(string $request, int $limit): Collection
    {
        $terms = $this->expand(TextNormalizer::keywords($request));

        if ($terms === []) {
            return collect();
        }

        $scored = Prompt::query()
            ->get(['id', 'code', 'type', 'titre', 'categorie', 'section', 'search_text'])
            ->map(fn (Prompt $prompt): array => ['prompt' => $prompt, 'score' => $this->score($prompt, $terms)])
            ->filter(fn (array $row): bool => $row['score'] > 0)
            ->sortByDesc('score')
            ->values();

        $picked = collect();
        foreach ($scored as $row) {
            if ($picked->count() >= $limit) {
                break;
            }
            if ($this->isDuplicate($row['prompt'], $picked)) {
                continue;
            }
            $picked->push($row['prompt']);
        }

        return Prompt::query()
            ->whereIn('id', $picked->pluck('id'))
            ->get()
            ->sortBy(fn (Prompt $prompt): int => $picked->search(fn (Prompt $p): bool => $p->id === $prompt->id))
            ->values();
    }

    /**
     * @param  list<string>  $keywords
     * @return array<string, float> stem => weight
     */
    private function expand(array $keywords): array
    {
        $terms = [];
        foreach ($keywords as $word) {
            $terms[TextNormalizer::stem($word)] = 1.0;
            foreach (config('prompteo.synonyms.'.$word, []) as $synonym) {
                $terms[TextNormalizer::stem($synonym)] ??= 0.5;
            }
        }

        return $terms;
    }

    /**
     * @param  array<string, float>  $terms
     */
    private function score(Prompt $prompt, array $terms): float
    {
        $title = ' '.TextNormalizer::normalize($prompt->titre).' ';
        $context = ' '.TextNormalizer::normalize($prompt->categorie.' '.$prompt->section).' ';
        $body = ' '.$prompt->search_text.' ';

        $score = 0.0;
        $matched = 0.0;
        foreach ($terms as $stem => $weight) {
            $hit = 0.0;
            if (str_contains($title, ' '.$stem)) {
                $hit += 4;
            }
            if (str_contains($context, ' '.$stem)) {
                $hit += 2;
            }
            if (str_contains($body, ' '.$stem)) {
                $hit += 1;
            }
            if ($hit > 0) {
                $matched += $weight;
                $score += $hit * $weight;
            }
        }

        if ($score === 0.0) {
            return 0.0;
        }

        $coverage = $matched / array_sum($terms);
        $typeBonus = $prompt->type === 'complet' ? 1.0 : 0.0;

        return $score * $coverage * $coverage + $typeBonus;
    }

    /**
     * @param  Collection<int, Prompt>  $picked
     */
    private function isDuplicate(Prompt $candidate, Collection $picked): bool
    {
        $words = array_map(TextNormalizer::stem(...), TextNormalizer::keywords($candidate->titre));

        return $picked->contains(function (Prompt $prompt) use ($candidate, $words): bool {
            if ($candidate->type === $prompt->type) {
                return false;
            }

            $other = array_map(TextNormalizer::stem(...), TextNormalizer::keywords($prompt->titre));
            $common = count(array_intersect($words, $other));

            return $common > 0 && $common >= max(count($words), count($other)) - 1 && min(count($words), count($other)) > 1;
        });
    }
}
