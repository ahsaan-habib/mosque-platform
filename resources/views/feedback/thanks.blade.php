@php($title = 'Thank You')
@extends('layouts.app')

@section('content')
<section class="site-container mx-auto px-6 py-24">
    <div class="mx-auto max-w-lg text-center reveal">
        <div class="mx-auto mb-8 flex h-24 w-24 items-center justify-center rounded-full bg-emerald-100 text-5xl">
            🎉
        </div>
        <p class="section-kicker">Received</p>
        <h1 class="section-title">Jazāk Allāhu Khayran!</h1>
        <p class="section-copy">
            Thank you for taking the time to share your feedback. Our team will review it carefully and use it to improve our services and community.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('home') }}"
                class="rounded-full bg-emerald-700 px-6 py-3 font-medium text-white transition hover:bg-emerald-800">
                Return to Home
            </a>
            <a href="{{ route('feedback.create') }}"
                class="rounded-full border border-emerald-200 bg-white px-6 py-3 font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50">
                Send Another
            </a>
        </div>
    </div>
</section>
@endsection
