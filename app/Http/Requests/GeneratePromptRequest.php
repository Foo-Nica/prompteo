<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GeneratePromptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'valeurs' => ['nullable', 'array', 'max:30'],
            'valeurs.*' => ['nullable', 'string', 'max:500'],
            'recherche' => ['nullable', 'integer'],
        ];
    }
}
