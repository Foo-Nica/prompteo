<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Models\ActionLog;
use App\Models\Prompt;
use App\Services\AccessService;
use App\Services\BracketFiller;
use App\Services\PromptSearch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(private AccessService $access) {}

    public function home(Request $request): View
    {
        $user = $request->user();

        return view('home', [
            'tier' => $this->access->tier($user),
            'remaining' => $this->access->remainingActions($user),
            'trialDay' => $this->access->trialDayNumber($user),
            'domains' => $this->domains(),
        ]);
    }

    /**
     * Run the search, keep the results in the action log and show them.
     * When the daily trial limit is reached the search still works, in simple mode.
     */
    public function store(SearchRequest $request, PromptSearch $search): RedirectResponse
    {
        $user = $request->user();
        $query = $request->validated('besoin');
        $full = $this->access->tier($user)->hasFullAccess() && $this->access->canAct($user);
        $limit = $full ? config('prompteo.choices.full') : config('prompteo.choices.free');

        $codes = $search->search($query, $limit)->pluck('code')->all();

        $log = $this->access->recordAction($user, ActionLog::TYPE_SEARCH, $query, null, ['results' => $codes], counted: $full);

        return redirect()->route('search.show', $log);
    }

    public function show(Request $request, ActionLog $log, BracketFiller $filler): View
    {
        abort_unless($log->user_id === $request->user()->id && $log->type === ActionLog::TYPE_SEARCH, 404);

        $codes = $log->results ?? [];
        $prompts = Prompt::query()->whereIn('code', $codes)->get()
            ->sortBy(fn (Prompt $prompt): int|false => array_search($prompt->code, $codes, true))
            ->values();

        return view('search.results', [
            'log' => $log,
            'prompts' => $prompts,
            'full' => $log->tier !== 'free',
            'filler' => $filler,
            'remaining' => $this->access->remainingActions($request->user()),
            'tier' => $this->access->tier($request->user()),
            'visible' => $log->tier !== 'free' ? config('prompteo.choices.full_visible') : config('prompteo.choices.free'),
        ]);
    }

    /**
     * @return list<array{label: string, count: int, color: string, query: string}>
     */
    private function domains(): array
    {
        $counts = Prompt::query()->selectRaw('categorie, count(*) as total')->groupBy('categorie')->pluck('total', 'categorie');
        $sum = fn (array $prefixes): int => (int) $counts->filter(fn ($total, $categorie): bool => collect($prefixes)->contains(fn ($p): bool => str_starts_with($categorie, $p)))->sum();

        return [
            ['label' => 'Images', 'count' => $sum(['Images']), 'color' => '#FFCC00', 'query' => 'image visuel'],
            ['label' => 'Vidéos', 'count' => $sum(['Vidéos']), 'color' => '#448AFF', 'query' => 'vidéo'],
            ['label' => 'Texte', 'count' => $sum(['Texte']), 'color' => '#37B679', 'query' => 'texte rédaction'],
            ['label' => 'Sites et apps', 'count' => $sum(['Sites']), 'color' => '#A779FF', 'query' => 'site web application'],
            ['label' => 'Marketing', 'count' => $sum(['Marketing']), 'color' => '#FF8A3D', 'query' => 'marketing publicité'],
            ['label' => 'Business', 'count' => $sum(['Business', 'Automatisation', 'Fondations', 'Maîtrise']), 'color' => '#E8E8EA', 'query' => 'business stratégie'],
        ];
    }
}
