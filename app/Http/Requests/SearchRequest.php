<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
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
            'besoin' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'besoin.required' => 'Décris ton besoin en une phrase.',
            'besoin.min' => 'Décris ton besoin en une phrase.',
            'besoin.max' => 'Ta demande est trop longue (500 caractères maximum).',
        ];
    }
}
