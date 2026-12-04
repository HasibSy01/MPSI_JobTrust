<?php

namespace App\Providers;

use App\Models\Cv;
use App\Models\DokumenPerusahaan;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Policies\CvPolicy;
use App\Policies\DokumenPerusahaanPolicy;
use App\Policies\LamaranPolicy;
use App\Policies\LowonganPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Cv::class, CvPolicy::class);
        Gate::policy(DokumenPerusahaan::class, DokumenPerusahaanPolicy::class);
        Gate::policy(Lowongan::class, LowonganPolicy::class);
        Gate::policy(Lamaran::class, LamaranPolicy::class);
    }
}
