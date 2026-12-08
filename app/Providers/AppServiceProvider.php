<?php

namespace App\Providers;

use App\Models\ProfilSekolah;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.public', function ($view): void {
            $profil = null;
            try {
                if (Schema::hasTable('profil_sekolah')) {
                    $profil = ProfilSekolah::first();
                }
            } catch (\Throwable) {
                $profil = null;
            }
            $view->with('profilSekolah', $profil);
        });
    }
}
