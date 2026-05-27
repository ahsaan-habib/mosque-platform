<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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

        // Handle missing Vite manifest with helpful error guidance
        $this->registerViteHelper();
    }

    /**
     * Register a helper to handle missing Vite manifest
     */
    private function registerViteHelper(): void
    {
        $manifestPath = public_path('build/manifest.json');
        
        // If manifest doesn't exist and we're not in a testing environment,
        // check if user needs to build assets
        if (!file_exists($manifestPath) && !app()->runningUnitTests() && !app()->runningInConsole()) {
            $viteDevServerRunning = @fsockopen('127.0.0.1', 5173, $errno, $errstr, 1);
            if ($viteDevServerRunning) {
                fclose($viteDevServerRunning);
            } else {
                // Dev server not running and manifest doesn't exist
                // This is helpful guidance, but we'll let it fail with proper message
                // User should either:
                // 1. Run: composer run dev (recommended)
                // 2. Or: npm run build && php artisan serve
            }
        }
    }
}
