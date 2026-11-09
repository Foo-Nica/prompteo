<?php

namespace App\Http\Controllers;

use App\Http\Requests\GeneratePromptRequest;
use App\Models\ActionLog;
use App\Models\Prompt;
use App\Services\AccessService;
use App\Services\BracketFiller;
use App\Services\Prefill\PrefillAssistant;
use App\Services\Recommendations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromptController extends Controller
{
    public function __construct(private AccessService $access, private BracketFiller $filler) {}

    /**
     * Form with one field per bracket, pre-filled from the client's request.
     */
    public function edit(Request $request, Prompt $prompt, PrefillAssistant $prefill): View|RedirectResponse
    {
        $user = $request->user();
        if (! $this->access->tier($user)->hasFullAccess()) {
            return redirect()->route('subscription.show')->with('status', 'La personnalisation des prompts fait partie de l\'abonnement.');
        }

        $search = $this->ownSearch($request);
        $brackets = $this->filler->brackets($prompt->texte);
        $suggested = $search ? $prefill->prefill((string) $search->query, $brackets) : [];

        return view('prompts.edit', [
            'prompt' => $prompt,
            'brackets' => $brackets,
            'values' => old('valeurs', $suggested),
            'suggested' => array_keys($suggested),
            'search' => $search,
            'attachments' => app(Recommendations::class)->attachments($prompt),
            'remaining' => $this->access->remainingActions($user),
            'tier' => $this->access->tier($user),
            'position' => $search ? (int) array_search($prompt->code, $search->results ?? [], true) + 1 : null,
            'total' => $search ? count($search->results ?? []) : null,
        ]);
    }

    public function update(GeneratePromptRequest $request, Prompt $prompt): RedirectResponse
    {
        $user = $request->user();
        if (! $this->access->tier($user)->hasFullAccess()) {
            return redirect()->route('subscription.show');
        }
        if (! $this->access->canAct($user)) {
            return back()->withInput()->with('status', 'Tu as utilisé toutes tes actions pour cette période.');
        }

        $brackets = $this->filler->brackets($prompt->texte);
        $values = array_intersect_key($request->validated('valeurs') ?? [], array_flip($brackets));

        $log = $this->access->recordAction($user, ActionLog::TYPE_FILL, null, $prompt->code, ['values' => $values]);

        return redirect()->route('prompts.ready', $log);
    }

    public function ready(Request $request, ActionLog $log, Recommendations $recommendations): View
    {
        abort_unless($log->user_id === $request->user()->id && $log->type === ActionLog::TYPE_FILL, 404);
        $prompt = Prompt::query()->where('code', $log->prompt_code)->firstOrFail();
        $values = $log->values ?? [];

        return view('prompts.ready', [
            'prompt' => $prompt,
            'filled' => $this->filler->fill($prompt->texte, $values),
            'html' => $this->filler->highlightFilled($prompt->texte, $values),
            'tool' => $recommendations->tool($prompt),
            'shortcuts' => $recommendations->shortcuts($prompt),
            'advice' => $recommendations->advice($prompt),
            'attachments' => $recommendations->attachments($prompt),
            'remaining' => $this->access->remainingActions($request->user()),
            'tier' => $this->access->tier($request->user()),
        ]);
    }

    private function ownSearch(Request $request): ?ActionLog
    {
        $id = $request->integer('recherche');

        return $id ? ActionLog::query()->where('user_id', $request->user()->id)->where('type', ActionLog::TYPE_SEARCH)->find($id) : null;
    }
}
