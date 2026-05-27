<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureViteManifestExists
{
    public function handle(Request $request, Closure $next): Response
    {
        // Only check in local/development environments where this is likely to be an issue
        if (!app()->isProduction() && !app()->runningInConsole()) {
            $manifestPath = public_path('build/manifest.json');
            
            if (!file_exists($manifestPath)) {
                // Check if Vite dev server is running
                $viteServerRunning = $this->isViteServerRunning();
                
                if (!$viteServerRunning) {
                    // Neither manifest nor dev server exists
                    return response(
                        $this->getHelpfulErrorPage(),
                        500,
                        ['Content-Type' => 'text/html; charset=UTF-8']
                    );
                }
            }
        }

        return $next($request);
    }

    private function isViteServerRunning(): bool
    {
        $connected = @fsockopen('127.0.0.1', 5173, $errno, $errstr, 1);
        if ($connected) {
            fclose($connected);
            return true;
        }
        return false;
    }

    private function getHelpfulErrorPage(): string
    {
        return <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vite Assets Not Found</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            padding: 40px;
        }
        h1 {
            color: #065f46;
            margin-bottom: 20px;
            font-size: 28px;
        }
        .emoji {
            font-size: 48px;
            margin-bottom: 20px;
            display: block;
        }
        p {
            color: #475569;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .solution {
            background: #f0fdf4;
            border-left: 4px solid #059669;
            padding: 16px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .solution h3 {
            color: #059669;
            margin-bottom: 12px;
            font-size: 14px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .solution p {
            margin: 0;
            font-size: 14px;
        }
        code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: "Monaco", "Courier New", monospace;
            font-size: 13px;
            color: #1f2937;
        }
        .command-block {
            background: #1f2937;
            color: #f3f4f6;
            padding: 16px;
            border-radius: 8px;
            font-family: "Monaco", "Courier New", monospace;
            font-size: 13px;
            margin: 12px 0;
            overflow-x: auto;
            line-height: 1.4;
        }
        .option {
            margin-bottom: 16px;
        }
        .option strong {
            color: #065f46;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #9ca3af;
            text-align: center;
        }
        a {
            color: #059669;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <span class="emoji">🚧</span>
        <h1>Vite Assets Not Found</h1>
        
        <p>The application is running without the Vite dev server and built assets are not present. This happens when running <code>php artisan serve</code> alone.</p>
        
        <div class="solution">
            <h3>✅ Solution 1: Recommended (Development)</h3>
            <p>Start everything with one command (Laravel server, Vite dev server, and queue listener):</p>
            <div class="command-block">$ composer run dev</div>
            <p>Then visit <a href="http://localhost:8000">http://localhost:8000</a></p>
        </div>
        
        <div class="solution">
            <h3>✅ Solution 2: Build Assets First</h3>
            <p>Build assets for production, then start Laravel server:</p>
            <div class="command-block">$ npm run build
$ php artisan serve</div>
            <p>Then visit <a href="http://localhost:8000">http://localhost:8000</a></p>
        </div>

        <div class="solution">
            <h3>✅ Solution 3: Use Helper Command</h3>
            <p>Use the built-in development setup command:</p>
            <div class="command-block">$ php artisan dev:setup</div>
        </div>

        <div class="footer">
            <p>📖 See <a href="https://laravel.com/docs/vite" target="_blank">Laravel Vite Documentation</a> for more info.</p>
        </div>
    </div>
</body>
</html>
HTML;
    }
}
