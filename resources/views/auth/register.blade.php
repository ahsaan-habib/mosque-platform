@php($title = 'Create Account')
@extends('layouts.app')

@section('content')
<section class="site-container mx-auto px-6 py-16 md:py-24">
    <div class="mx-auto max-w-lg">
        <div class="reveal glass-card p-8 md:p-10">
            <div class="mb-8 text-center">
                <p class="section-kicker">Community</p>
                <h1 class="section-title">Create your account</h1>
                <p class="section-copy">Join the community to save notification preferences, give feedback, and stay connected.</p>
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

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5" novalidate>
                @csrf

                <div>
                    <label class="form-label" for="name">Full Name</label>
                    <input id="name" class="form-input" type="text" name="name" value="{{ old('name') }}"
                        autocomplete="name" required placeholder="e.g. Ahmed Hassan">
                </div>

                <div>
                    <label class="form-label" for="email">Email Address</label>
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}"
                        autocomplete="email" required placeholder="you@example.com">
                </div>

                <div>
                    <label class="form-label" for="password">Password</label>
                    <input id="password" class="form-input" type="password" name="password"
                        autocomplete="new-password" required placeholder="At least 8 characters">
                </div>

                <div>
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" class="form-input" type="password"
                        name="password_confirmation" autocomplete="new-password" required>
                </div>

                {{-- Detect timezone client-side --}}
                <input type="hidden" name="timezone" id="tz-input" value="{{ old('timezone', 'UTC') }}">

                <button type="submit"
                    class="w-full rounded-full bg-emerald-700 px-6 py-3 font-medium text-white transition hover:bg-emerald-800">
                    Create Account
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:underline">Sign in</a>
            </p>
        </div>
    </div>
</section>

<script>
    const tzInput = document.getElementById('tz-input');
    if (tzInput) {
        try {
            tzInput.value = Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC';
        } catch (e) {}
    }
</script>
@endsection
