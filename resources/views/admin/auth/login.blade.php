<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Login</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700|amiri:400,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="grid min-h-screen place-items-center bg-[var(--admin-bg)] px-6 text-slate-900">
        <div class="w-full max-w-md rounded-[2rem] border border-emerald-900/10 bg-white p-8 shadow-2xl shadow-emerald-900/10 backdrop-blur-xl">
            <p class="font-arabic text-center text-3xl text-emerald-700">بسم الله</p>
            <h1 class="mt-4 text-center text-3xl font-semibold">Admin Login</h1>
            @if (app()->environment('local'))
                <p class="mt-2 text-center text-sm text-slate-500">Default seeded account: `{{ config('mosque.admin_email') }}` / `password`</p>
            @endif
            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label class="form-label">Email</label>
                    <input class="form-input" type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Password</label>
                    <input class="form-input" type="password" name="password" required>
                </div>
                <label class="flex items-center gap-3 text-sm text-slate-500">
                    <input type="checkbox" name="remember" class="rounded border-white/20 bg-transparent">
                    Remember this device
                </label>
                <button class="w-full rounded-full bg-emerald-700 px-5 py-3 font-medium text-white transition hover:bg-emerald-800">Sign in</button>
            </form>
        </div>
        @includeIf('components.cookie-notice', [
            'context' => 'admin',
            'mode' => 'essential',
            'title' => 'Essential cookies for sign-in',
            'message' => 'This login uses essential cookies to secure your session and protect the form.',
            'details' => 'The site does not use advertising or analytics cookies here. These cookies are limited to security, CSRF protection, and keeping your authenticated session active.',
            'dismissLabel' => 'Continue',
        ])
    </body>
</html>
