<?php

namespace Tests\Feature;

use App\Models\Prompt;
use App\Models\Shortcut;
use App\Services\BracketFiller;
use App\Services\Prefill\HeuristicPrefill;
use App\Services\PromptSearch;
use App\Services\Recommendations;
use App\Support\TextNormalizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromptEngineTest extends TestCase
{
    use RefreshDatabase;

    public function test_filling_replaces_only_the_brackets(): void
    {
        $filler = new BracketFiller;
        $text = 'SUJET : [description de la personne], tenue [tenue], fond [fond]';

        $filled = $filler->fill($text, ['description de la personne' => 'moi', 'tenue' => 'costume bleu', 'fond' => '']);

        $this->assertSame('SUJET : moi, tenue costume bleu, fond [fond]', $filled);
        $this->assertSame(['description de la personne', 'tenue', 'fond'], $filler->brackets($text));
    }

    public function test_highlighting_escapes_html_from_clients(): void
    {
        $html = (new BracketFiller)->highlightFilled('Logo [nom]', ['nom' => '<script>x</script>']);

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('<span class="filled">', $html);
    }

    public function test_search_prefers_matching_titles(): void
    {
        $match = Prompt::factory()->create([
            'titre' => 'Portrait corporate classique',
            'search_text' => TextNormalizer::normalize('Portrait corporate classique cadrage buste'),
        ]);
        Prompt::factory()->create([
            'titre' => 'Logo minimaliste',
            'section' => 'Logos minimalistes',
            'categorie' => 'Images - Logos',
            'search_text' => TextNormalizer::normalize('Logo minimaliste forme simple'),
        ]);

        $results = app(PromptSearch::class)->search('shooting photo corporate pour LinkedIn', 5);

        $this->assertTrue($results->first()->is($match));
        $this->assertCount(1, $results);
    }

    public function test_heuristic_prefill_keeps_the_clients_face(): void
    {
        $values = (new HeuristicPrefill)->prefill(
            'Je veux garder mon visage et mes lunettes',
            ['description de la personne', 'tenue'],
        );

        $this->assertSame(
            ['description de la personne' => "moi, d'après la photo fournie : préserver fidèlement le visage et les lunettes"],
            $values,
        );
    }

    public function test_recommendations_follow_the_category(): void
    {
        Shortcut::factory()->create(['commande' => '/corporate']);
        Shortcut::factory()->create(['commande' => '/hdreal']);
        $prompt = Prompt::factory()->create(['categorie' => 'Images - Shooting photo']);

        $recommendations = app(Recommendations::class);

        $this->assertSame('Gemini · Nano Banana', $recommendations->tool($prompt)['nom']);
        $this->assertSame(['/corporate', '/hdreal'], $recommendations->shortcuts($prompt)->pluck('commande')->all());
        $this->assertCount(4, $recommendations->advice($prompt));
    }
}
