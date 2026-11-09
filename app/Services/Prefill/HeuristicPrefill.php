<?php

namespace App\Services\Prefill;

use App\Support\TextNormalizer;

/**
 * Free pre-fill without any AI call: covers the most frequent cases
 * (the client's own face, a product, a brand named in the request).
 */
class HeuristicPrefill implements PrefillAssistant
{
    /**
     * @param  list<string>  $brackets
     * @return array<string, string>
     */
    public function prefill(string $request, array $brackets): array
    {
        $normalized = ' '.TextNormalizer::normalize($request).' ';
        $values = [];

        $keepsOwnFace = preg_match('/ (mon visage|mes traits|ma photo|moi meme|garder mon|mon portrait) /', $normalized) === 1;
        $keeps = [];
        foreach (['visage' => 'le visage', 'lunettes' => 'les lunettes', 'coiffure' => 'la coiffure', 'barbe' => 'la barbe', 'bijoux' => 'les bijoux', 'montre' => 'la montre', 'chaine' => 'la chaîne'] as $word => $label) {
            if (str_contains($normalized, ' '.$word.' ')) {
                $keeps[] = $label;
            }
        }

        foreach ($brackets as $bracket) {
            $key = TextNormalizer::normalize($bracket);
            if (($keepsOwnFace || $keeps !== []) && preg_match('/^(description de la )?personne/', $key) === 1) {
                $traits = $keeps === [] ? 'le visage' : implode(' et ', $keeps);
                $values[$bracket] = "moi, d'après la photo fournie : préserver fidèlement ".$traits;
            }
        }

        return $values;
    }
}
