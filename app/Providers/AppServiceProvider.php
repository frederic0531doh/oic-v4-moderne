<?php

namespace App\Providers;

use App\Models\FormSubmission;
use App\Routing\LocalizedUrlGenerator;
use App\Support\Localization;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Site bilingue (comme la v3) : route('nom') donne l'adresse de la langue courante (/en/… en anglais).
        $this->app->extend('url', fn (UrlGenerator $url): UrlGenerator => LocalizedUrlGenerator::fromGenerator($url));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Le français est la langue par défaut du site (comme APP_LOCALE=fr dans la v3), quelle que soit
        // APP_LOCALE : hors requête (tests, console, files d'attente), route('nom') donne l'adresse française.
        Localization::apply(Localization::DEFAULT);

        $this->configureDefaults();
        $this->configureAdmin();
        $this->configureChatbot();
    }

    /**
     * Chatbot « Assistant virtuel » : nombre de questions par minute et par visiteur (adresse IP).
     */
    protected function configureChatbot(): void
    {
        RateLimiter::for('oic-chatbot', fn (Request $request): Limit => Limit::perMinute((int) config('oic.chatbot.per_minute'))
            ->by($request->ip())
            ->response(fn (): JsonResponse => response()->json([
                'message' => __('oic.chatbot_too_many'),
            ], 429)));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    /**
     * Administration (/admin, reprise de la v3) : adresses en français (/nouveau, /modifier),
     * compteur des demandes à traiter dans le menu, limitation des tentatives de connexion.
     */
    protected function configureAdmin(): void
    {
        Route::resourceVerbs(['create' => 'nouveau', 'edit' => 'modifier']);

        View::composer('layouts.admin', fn (ViewContract $view) => $view->with('adminPendingCount', FormSubmission::query()->unhandled()->count()));

        RateLimiter::for('admin-login', fn (Request $request): Limit => Limit::perMinute(5)->by(
            Str::transliterate(Str::lower($request->string('username')).'|'.$request->ip())
        ));
    }
}
