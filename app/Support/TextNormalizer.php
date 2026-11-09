<?php

namespace App\Support;

use Illuminate\Support\Str;

class TextNormalizer
{
    /**
     * French words that carry no meaning for the search.
     *
     * @var list<string>
     */
    private const STOPWORDS = [
        'a', 'au', 'aux', 'avec', 'ce', 'ces', 'cette', 'dans', 'de', 'des', 'du', 'en', 'et', 'est',
        'je', 'j', 'la', 'le', 'les', 'leur', 'ma', 'mais', 'me', 'mes', 'mon', 'ne', 'ni', 'nos',
        'notre', 'ou', 'par', 'pas', 'pour', 'qu', 'que', 'qui', 'sa', 'se', 'ses', 'son', 'sur',
        'ta', 'te', 'tes', 'ton', 'tu', 'un', 'une', 'vos', 'votre', 'vous', 'veux', 'voudrais',
        'faire', 'fais', 'moi', 'il', 'elle', 'on', 'nous', 'y', 'l', 'd', 'c', 's', 'n', 'm', 't',
        'aide', 'aider', 'besoin', 'creer', 'cree', 'genere', 'generer', 'prompt', 'prompts', 'ia',
    ];

    /**
     * Lowercase, remove accents and punctuation, keep single spaces.
     */
    public static function normalize(string $text): string
    {
        $text = Str::lower(Str::ascii($text));
        $text = preg_replace('/[^a-z0-9]+/', ' ', $text) ?? '';

        return trim(preg_replace('/\s+/', ' ', $text) ?? '');
    }

    /**
     * Meaningful search words of a request, de-duplicated.
     *
     * @return list<string>
     */
    public static function keywords(string $text): array
    {
        $words = explode(' ', self::normalize($text));
        $words = array_filter($words, fn (string $word): bool => strlen($word) > 1 && ! in_array($word, self::STOPWORDS, true));

        return array_values(array_unique($words));
    }

    /**
     * Light French stemming so "logos", "logo" and "photographie", "photo" meet.
     */
    public static function stem(string $word): string
    {
        foreach (['ements', 'ement', 'ations', 'ation', 'iques', 'ique', 'eurs', 'euse', 'eur', 'ees', 'ee', 'es', 's', 'e', 'x'] as $suffix) {
            if (strlen($word) - strlen($suffix) >= 4 && str_ends_with($word, $suffix)) {
                return substr($word, 0, -strlen($suffix));
            }
        }

        return $word;
    }
}
