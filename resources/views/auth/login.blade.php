@php($title = 'Sign In')
@extends('layouts.app')

@section('content')
<section class="site-container mx-auto px-6 py-16 md:py-24">
    <div class="mx-auto max-w-lg">
        <div class="reveal glass-card p-8 md:p-10">
            <div class="mb-8 text-center">
                <p class="section-kicker">Community</p>
                <h1 class="section-title">Sign in</h1>
                <p class="section-copy">Access your profile, notification settings, and community features.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-300/40 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                    <ul class="space-y-1 list-disc pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-300/30 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5" novalidate>
                @csrf

                <div>
                    <label class="form-label" for="email">Email Address</label>
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}"
                        autocomplete="email" required>
                </div>

                <div>
                    <label class="form-label" for="password">Password</label>
                    <input id="password" class="form-input" type="password" name="password"
                        autocomplete="current-password" required>
                </div>

                <div class="flex items-center gap-2">
                    <input id="remember" type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300">
                    <label for="remember" class="text-sm text-slate-600">Keep me signed in</label>
                </div>

                <button type="submit"
                    class="w-full rounded-full bg-emerald-700 px-6 py-3 font-medium text-white transition hover:bg-emerald-800">
                    Sign In
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-emerald-700 hover:underline">Create one free</a>
            </p>
        </div>
    </div>
</section>
@endsection
