<?php

namespace App\Providers;

use App\Services\Payments\RazorpayService;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(RazorpayService::class, static fn () => RazorpayService::make());
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (App::environment('production')) {
            Event::listen(CommandStarting::class, function (CommandStarting $event) {
                $blockedCommands = [
                    'migrate:fresh',
                    'migrate:reset',
                    'migrate:rollback',
                    'migrate:wipe',
                    'db:wipe',
                ];

                if (in_array($event->command, $blockedCommands, true)) {
                    throw new \RuntimeException(
                        "The '{$event->command}' command is disabled in production to protect the database."
                    );
                }
            });
        }

        // Register View Composers
        \Illuminate\Support\Facades\View::composer(
            'layouts.user',
            \App\View\Composers\ExtensionModalComposer::class
        );
    }
}
