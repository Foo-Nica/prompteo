<?php

namespace Tests\Feature;

use App\Models\ActionLog;
use App\Models\Prompt;
use App\Models\Shortcut;
use App\Models\User;
use App\Support\TextNormalizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientJourneyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['classique', 'signature', 'premium', 'dirigeant', 'magazine', 'studio'] as $word) {
            Prompt::factory()->create([
                'titre' => 'Portrait corporate '.$word,
                'search_text' => TextNormalizer::normalize('Portrait corporate '.$word.' SUJET'),
            ]);
        }
        Shortcut::factory()->create(['commande' => '/corporate']);
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('Recevoir mon lien de connexion');
    }

    public function test_a_trial_search_returns_five_counted_choices(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('search.store'), ['besoin' => 'shooting photo corporate']);

        $log = ActionLog::query()->sole();
        $response->assertRedirect(route('search.show', $log));
        $this->assertCount(5, $log->results);
        $this->assertSame('trial', $log->tier);
        $this->assertSame(1, $user->fresh()->trial_days_used);

        $this->actingAs($user)->get(route('search.show', $log))
            ->assertOk()
            ->assertSee('Choix 1 / 5')
            ->assertSee('Personnaliser')
            ->assertSee('Voir 2 autres choix');
    }

    public function test_after_the_trial_search_stays_open_with_two_choices(): void
    {
        $user = User::factory()->trialExhausted()->create();

        $this->actingAs($user)->post(route('search.store'), ['besoin' => 'shooting photo corporate']);

        $log = ActionLog::query()->sole();
        $this->assertCount(2, $log->results);
        $this->assertSame('free', $log->tier);

        $this->actingAs($user)->get(route('search.show', $log))
            ->assertOk()
            ->assertSee('Choix 2 / 2')
            ->assertDontSee('Personnaliser')
            ->assertSee("Avec l'abonnement, tu débloques", false);

        $prompt = Prompt::query()->first();
        $this->actingAs($user)->get(route('prompts.edit', $prompt->code))->assertRedirect(route('subscription.show'));
    }

    public function test_a_subscriber_fills_the_brackets_and_gets_the_advice(): void
    {
        $user = User::factory()->subscribed()->create();
        $this->actingAs($user)->post(route('search.store'), ['besoin' => 'shooting photo corporate, garder mon visage et mes lunettes']);
        $search = ActionLog::query()->sole();
        $prompt = Prompt::query()->where('code', $search->results[0])->first();

        $this->actingAs($user)->get(route('prompts.edit', ['prompt' => $prompt->code, 'recherche' => $search->id]))
            ->assertOk()
            ->assertSee('Rempli depuis ta demande')
            ->assertSee('préserver fidèlement le visage et les lunettes', false);

        $response = $this->actingAs($user)->post(route('prompts.update', $prompt->code), [
            'recherche' => $search->id,
            'valeurs' => ['description de la personne' => 'moi', 'tenue' => 'costume bleu marine', 'couleur de fond' => 'bleu uni', 'intrus' => 'x'],
        ]);

        $fill = ActionLog::query()->where('type', ActionLog::TYPE_FILL)->sole();
        $response->assertRedirect(route('prompts.ready', $fill));
        $this->assertArrayNotHasKey('intrus', $fill->values);

        $this->actingAs($user)->get(route('prompts.ready', $fill))
            ->assertOk()
            ->assertSee('costume bleu marine')
            ->assertSee('Gemini · Nano Banana')
            ->assertSee('/corporate')
            ->assertSee('Conseils pas à pas');
    }

    public function test_clients_cannot_open_someone_elses_results(): void
    {
        $owner = User::factory()->create();
        $log = ActionLog::factory()->create(['user_id' => $owner->id, 'results' => []]);

        $this->actingAs(User::factory()->create())->get(route('search.show', $log))->assertNotFound();
    }

    public function test_the_library_pages_are_open_to_every_client(): void
    {
        $user = User::factory()->trialExhausted()->create();

        $this->actingAs($user)->get(route('library.shortcuts'))->assertOk()->assertSee('/corporate');
        $this->actingAs($user)->get(route('library.tools'))->assertOk();
    }
}
