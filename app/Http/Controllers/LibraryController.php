<?php

namespace App\Http\Controllers;

use App\Models\AiTool;
use App\Models\Shortcut;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function shortcuts(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));

        $shortcuts = Shortcut::query()
            ->when($term !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('commande', 'like', '%'.$term.'%')
                ->orWhere('description', 'like', '%'.$term.'%')))
            ->orderBy('id')
            ->get()
            ->groupBy('partie');

        return view('library.shortcuts', ['groups' => $shortcuts, 'term' => $term]);
    }

    public function tools(): View
    {
        return view('library.tools', ['groups' => AiTool::query()->orderBy('id')->get()->groupBy('domaine')]);
    }
}
