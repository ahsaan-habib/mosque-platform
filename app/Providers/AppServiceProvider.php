<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('*', function ($view): void {
            $settings = null;

            try {
                if (Schema::hasTable('site_settings')) {
                    $settings = SiteSetting::query()->first();
                }
            } catch (\Throwable) {
                $settings = null;
            }

            $view->with('siteSettings', $settings);
        });
    }
}
