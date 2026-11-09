<?php

namespace App\Providers;

use App\Services\Prefill\AnthropicPrefill;
use App\Services\Prefill\HeuristicPrefill;
use App\Services\Prefill\PrefillAssistant;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PrefillAssistant::class, fn ($app): PrefillAssistant => config('prompteo.ai.driver') === 'anthropic'
            ? $app->make(AnthropicPrefill::class)
            : $app->make(HeuristicPrefill::class));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
