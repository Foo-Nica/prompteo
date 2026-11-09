<?php

namespace App\Console\Commands;

use App\Services\BuyerAccounts;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('prompteo:importer-acheteurs {fichier : CSV exporté de Chariow, avec une colonne email} {--sans-email : Créer les comptes sans envoyer le lien de connexion}')]
#[Description('Crée les comptes Prompteo des acheteurs existants du pack (3 jours d\'essai offerts)')]
class ImportBuyers extends Command
{
    public function handle(BuyerAccounts $accounts): int
    {
        $path = $this->argument('fichier');
        if (! is_readable($path)) {
            $this->error('Fichier introuvable : '.$path);

            return self::FAILURE;
        }

        $handle = fopen($path, 'r');
        $first = fgetcsv($handle, separator: $this->separator($path)) ?: [];
        $header = array_map(fn ($cell): string => mb_strtolower(trim((string) $cell)), $first);
        $emailColumn = array_search('email', $header, true);
        $nameColumn = array_search('nom', $header, true);
        if ($emailColumn === false) {
            $emailColumn = 0;
            rewind($handle);
        }

        $created = 0;
        $skipped = 0;
        while (($row = fgetcsv($handle, separator: $this->separator($path))) !== false) {
            $email = trim((string) ($row[$emailColumn] ?? ''));
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;

                continue;
            }

            $user = $accounts->createFromPurchase($email, $nameColumn !== false ? ($row[$nameColumn] ?? null) : null, ! $this->option('sans-email'));
            $user->wasRecentlyCreated ? $created++ : $skipped++;
        }
        fclose($handle);

        $this->info($created.' compte(s) créé(s), '.$skipped.' ligne(s) ignorée(s) (déjà inscrits ou email invalide).');

        return self::SUCCESS;
    }

    private function separator(string $path): string
    {
        $line = (string) fgets(fopen($path, 'r'));

        return substr_count($line, ';') > substr_count($line, ',') ? ';' : ',';
    }
}
