<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        foreach (['about', 'home', 'portofolio'] as $nama) {
            config([$nama => require resource_path("menu/$nama.php")]);
        }
    }
}