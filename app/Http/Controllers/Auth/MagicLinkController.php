<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\MagicLoginLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class MagicLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Send a one-time login link. The answer is the same whether the email
     * exists or not, so nobody can test which emails bought the pack.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']], [
            'email.required' => 'Indique l\'email utilisé pour acheter le pack.',
            'email.email' => 'Cet email ne semble pas valide.',
        ]);

        $user = User::query()->where('email', mb_strtolower(trim($data['email'])))->first();

        if ($user) {
            $url = URL::temporarySignedRoute('login.magic', now()->addMinutes(30), ['user' => $user->id]);
            $user->notify(new MagicLoginLink($url));
        }

        return back()->with('status', 'Si cet email a acheté le pack, un lien de connexion vient d\'y être envoyé. Il reste valable 30 minutes.');
    }

    public function show(Request $request, User $user): RedirectResponse
    {
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
