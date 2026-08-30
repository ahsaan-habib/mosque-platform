<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

class GenerateVapidKeysCommand extends Command
{
    protected $signature = 'push:vapid-keys {--write : Append the pair to .env if it has no VAPID keys yet}';

    protected $description = 'Generate a VAPID key pair for browser push notifications';

    public function handle(): int
    {
        $keys = VAPID::createVapidKeys();

        $this->newLine();
        $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
        $this->newLine();

        if (! $this->option('write')) {
            $this->comment('Copy these into .env, then run: php artisan config:clear');

            return self::SUCCESS;
        }

        $path = base_path('.env');

        if (! is_file($path)) {
            $this->error('.env not found — copy the values above in by hand.');

            return self::FAILURE;
        }

        $env = file_get_contents($path);

        // Rotating a key pair silently unsubscribes every browser already
        // subscribed under the old one, so an existing pair is never replaced.
        if (preg_match('/^VAPID_PUBLIC_KEY=\S/m', $env)) {
            $this->warn('.env already has a VAPID key pair — left untouched.');
            $this->comment('Replace it by hand only if you accept that every existing subscription stops working.');

            return self::SUCCESS;
        }

        $env = preg_replace('/^VAPID_(PUBLIC|PRIVATE)_KEY=.*$\n?/m', '', $env);

        file_put_contents($path, rtrim($env, "\n")."\n\nVAPID_PUBLIC_KEY={$keys['publicKey']}\nVAPID_PRIVATE_KEY={$keys['privateKey']}\n");

        $this->info('Written to .env. Run: php artisan config:clear');

        return self::SUCCESS;
    }
}
