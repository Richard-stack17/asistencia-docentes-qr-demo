<?php

namespace App\Providers;

use App\Models\Docente;
use App\Observers\DocenteObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        App::setLocale('es');
        Paginator::useTailwind();

        Docente::observe(DocenteObserver::class);

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
