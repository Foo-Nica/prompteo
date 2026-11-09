<?php

namespace App\Models;

use Database\Factories\PromptFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'type', 'categorie', 'partie', 'chapitre', 'section', 'renvoi_chapitre', 'titre', 'outils', 'texte', 'crochets', 'a_joindre', 'a_joindre_conseille', 'conseils', 'search_text'])]
class Prompt extends Model
{
    /** @use HasFactory<PromptFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'crochets' => 'array',
            'a_joindre' => 'array',
            'a_joindre_conseille' => 'array',
        ];
    }

    /**
     * Short label shown in the yellow badge, e.g. "SHOOTING PHOTO · CH. 14".
     */
    public function badge(): string
    {
        $categorie = str_contains($this->categorie, ' - ')
            ? explode(' - ', $this->categorie, 2)[1]
            : $this->categorie;

        $chapitre = null;
        if ($this->chapitre && preg_match('/Chapitre (\d+)/', $this->chapitre, $m)) {
            $chapitre = 'CH. '.$m[1];
        } elseif ($this->renvoi_chapitre) {
            $chapitre = 'CH. '.$this->renvoi_chapitre;
        }

        return mb_strtoupper($categorie).($chapitre ? ' · '.$chapitre : '');
    }
}
