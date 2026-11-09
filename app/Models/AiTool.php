<?php

namespace App\Models;

use Database\Factories\AiToolFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'nom', 'accroche', 'description', 'points', 'domaine'])]
class AiTool extends Model
{
    /** @use HasFactory<AiToolFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['points' => 'array'];
    }
}
