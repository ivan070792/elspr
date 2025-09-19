<?php

namespace App\Providers;

use App\Services\DocumentService;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        //
        $this->app->bind(DocumentService::class);
        $this->app->singleton('ajax.response', function ($app) {
            return new \App\Services\AjaxResponseService();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        setlocale(LC_ALL, 'ru_RU.utf8');
        Carbon::setLocale(config('app.locale'));
    }
}
