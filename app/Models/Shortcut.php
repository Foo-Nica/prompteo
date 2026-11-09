<?php

namespace App\Models;

use Database\Factories\ShortcutFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'commande', 'description', 'icone', 'partie', 'categorie', 'plateforme', 'usage'])]
class Shortcut extends Model
{
    /** @use HasFactory<ShortcutFactory> */
    use HasFactory;
}
