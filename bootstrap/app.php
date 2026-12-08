<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsureViteManifestExists;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);

        $middleware->web(append: [
            SetLocale::class,
            EnsureViteManifestExists::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('admin.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

$configuredPublicPath = $_ENV['APP_PUBLIC_PATH'] ?? $_SERVER['APP_PUBLIC_PATH'] ?? null;

if (is_string($configuredPublicPath) && $configuredPublicPath !== '') {
    $publicPath = str_starts_with($configuredPublicPath, DIRECTORY_SEPARATOR)
        ? $configuredPublicPath
        : dirname(__DIR__).DIRECTORY_SEPARATOR.$configuredPublicPath;

    $app->usePublicPath($publicPath);
}

return $app;
