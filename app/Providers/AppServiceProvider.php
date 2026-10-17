<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Страховка от N+1: если код запросил связь, которую забыли
        // загрузить через with(), Laravel сразу покажет ошбику -
        // но только пока сайт работает на вашем компьютере.
        Model::preventLazyLoading(!$this->app->isProduction());

    }
}
