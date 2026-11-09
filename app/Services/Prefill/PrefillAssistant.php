<?php

namespace App\Services\Prefill;

interface PrefillAssistant
{
    /**
     * Suggest a value for each bracket from what the client already wrote.
     * Only brackets the request really answers get a value.
     *
     * @param  list<string>  $brackets
     * @return array<string, string>
     */
    public function prefill(string $request, array $brackets): array;
}
