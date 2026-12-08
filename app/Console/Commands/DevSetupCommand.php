<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

class DevSetupCommand extends Command
{
    protected $signature = 'dev:setup {--build-only : Only build assets without running servers}';

    protected $description = 'Set up the development environment with Vite dev server and Laravel server';

    public function handle(): int
    {
        $this->info('🕌 Setting up Mosque Portal development environment...');
        $this->newLine();

        // Check if npm is installed
        if (! $this->commandExists('npm')) {
            $this->error('❌ npm not found. Please install Node.js first.');

            return 1;
        }

        // Check if npm packages are installed
        if (! is_dir(base_path('node_modules'))) {
            $this->info('📦 Installing npm packages...');
            if (Process::run('npm install')->failed()) {
                $this->error('❌ Failed to install npm packages.');

                return 1;
            }
        }

        $this->info('✅ npm packages ready');

        if ($this->option('build-only')) {
            $this->info('🔨 Building assets for production...');
            if (Process::run('npm run build')->failed()) {
                $this->error('❌ Failed to build assets.');

                return 1;
            }
            $this->info('✅ Assets built successfully!');
            $this->newLine();
            $this->info('You can now run: php artisan serve');

            return 0;
        }

        $this->newLine();
        $this->info('🚀 Starting development servers...');
        $this->newLine();
        $this->info('   💻 Laravel server  → http://localhost:8000');
        $this->info('   🎨 Vite dev server → http://localhost:5173');
        $this->info('   📦 Queue listener  → running in background');
        $this->newLine();
        $this->info('Press Ctrl+C to stop all servers');
        $this->newLine();

        // Run the dev command from composer.json
        $exitCode = Process::forever()->run('composer run dev')->exitCode();

        return $exitCode ?? 0;
    }

    private function commandExists(string $command): bool
    {
        $result = Process::run("which $command")->successful();

        return $result || Process::run("where $command")->successful();
    }
}
