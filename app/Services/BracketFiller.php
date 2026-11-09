<?php

namespace App\Services;

class BracketFiller
{
    private const PATTERN = '/\[([^\[\]]+)\]/u';

    /**
     * Bracket labels of a prompt, in order, without duplicates.
     *
     * @return list<string>
     */
    public function brackets(string $text): array
    {
        preg_match_all(self::PATTERN, $text, $matches);

        return array_values(array_unique(array_map('trim', $matches[1])));
    }

    /**
     * Replace each [label] with the client's value. Empty values keep the bracket.
     * The prompt text itself is never rewritten: only the brackets change.
     *
     * @param  array<string, string|null>  $values
     */
    public function fill(string $text, array $values): string
    {
        return preg_replace_callback(self::PATTERN, function (array $match) use ($values): string {
            $value = trim((string) ($values[trim($match[1])] ?? ''));

            return $value === '' ? $match[0] : $value;
        }, $text) ?? $text;
    }

    /**
     * HTML of the original prompt with every bracket highlighted.
     */
    public function highlightBrackets(string $text): string
    {
        return preg_replace(
            '/\[([^\[\]]+)\]/u',
            '<span class="bracket">[$1]</span>',
            e($text)
        ) ?? e($text);
    }

    /**
     * HTML of the filled prompt with the client's values underlined.
     *
     * @param  array<string, string|null>  $values
     */
    public function highlightFilled(string $text, array $values): string
    {
        $html = '';
        $offset = 0;
        preg_match_all(self::PATTERN, $text, $matches, PREG_OFFSET_CAPTURE);

        foreach ($matches[0] as $index => [$whole, $position]) {
            $html .= e(substr($text, $offset, $position - $offset));
            $value = trim((string) ($values[trim($matches[1][$index][0])] ?? ''));
            $html .= $value === ''
                ? '<span class="bracket">'.e($whole).'</span>'
                : '<span class="filled">'.e($value).'</span>';
            $offset = $position + strlen($whole);
        }

        return $html.e(substr($text, $offset));
    }
}
