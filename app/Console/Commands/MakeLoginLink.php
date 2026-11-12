<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\URL;

#[Signature('prompteo:lien {email : Email du compte} {--creer : Créer le compte s\'il n\'existe pas}')]
#[Description('Affiche un lien de connexion valable 1 heure (utile tant que l\'envoi d\'emails n\'est pas configuré)')]
class MakeLoginLink extends Command
{
    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $user = User::query()->where('email', $email)->first();

        if (! $user && $this->option('creer')) {
            $user = User::query()->create(['email' => $email, 'source' => 'manuel']);
        }

        if (! $user) {
            $this->error('Aucun compte pour '.$email.'. Ajoute --creer pour le créer.');

            return self::FAILURE;
        }

        $this->line(URL::temporarySignedRoute('login.magic', now()->addHour(), ['user' => $user->id]));

        return self::SUCCESS;
    }
}
