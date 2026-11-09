<?php

use App\Http\Controllers\Auth\MagicLinkController;
use App\Http\Controllers\ChariowWebhookController;
use App\Http\Controllers\FedaPayWebhookController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\PromptController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [MagicLinkController::class, 'create'])->name('login');
    Route::post('/connexion', [MagicLinkController::class, 'store'])->middleware('throttle:6,1')->name('login.send');
});
Route::get('/connexion/{user}', [MagicLinkController::class, 'show'])->middleware('signed')->name('login.magic');

Route::middleware('auth')->group(function () {
    Route::get('/', [SearchController::class, 'home'])->name('home');
    Route::post('/recherche', [SearchController::class, 'store'])->middleware('throttle:30,1')->name('search.store');
    Route::get('/recherche/{log}', [SearchController::class, 'show'])->name('search.show');

    Route::get('/prompts/{prompt:code}/personnaliser', [PromptController::class, 'edit'])->name('prompts.edit');
    Route::post('/prompts/{prompt:code}/generer', [PromptController::class, 'update'])->middleware('throttle:30,1')->name('prompts.update');
    Route::get('/prompts/pret/{log}', [PromptController::class, 'ready'])->name('prompts.ready');

    Route::get('/commandes', [LibraryController::class, 'shortcuts'])->name('library.shortcuts');
    Route::get('/ia-secretes', [LibraryController::class, 'tools'])->name('library.tools');

    Route::get('/abonnement', [SubscriptionController::class, 'show'])->name('subscription.show');
    Route::post('/abonnement', [SubscriptionController::class, 'store'])->middleware('throttle:10,1')->name('subscription.store');
    Route::get('/abonnement/retour/{payment}', [SubscriptionController::class, 'return'])->name('subscription.return');

    Route::post('/deconnexion', [MagicLinkController::class, 'destroy'])->name('logout');
});

Route::post('/webhooks/fedapay', FedaPayWebhookController::class)->name('webhooks.fedapay');
Route::post('/webhooks/chariow', ChariowWebhookController::class)->name('webhooks.chariow');
