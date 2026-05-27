@php($title = __('ui.nav.gallery'))
@extends('layouts.app')

@section('content')
    <section class="page-section">
        <div class="page-header">
            <p class="section-kicker">{{ __('ui.nav.gallery') }}</p>
            <h1 class="section-title">{{ __('ui.pages.gallery_title') }}</h1>
            <p class="section-copy">{{ __('ui.pages.gallery_copy') }}</p>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($photos as $photo)
                <figure class="group overflow-hidden rounded-[2rem] border border-emerald-900/10 bg-white">
                    <img src="{{ $photo->resolved_image_url }}" alt="{{ $photo->localized('title') }}" class="h-80 w-full object-cover transition duration-700 group-hover:scale-105">
                    <figcaption class="p-5">
                        <p class="text-xl font-semibold">{{ $photo->localized('title') }}</p>
                        <p class="mt-2 text-sm text-slate-600">{{ $photo->localized('caption') }}</p>
                    </figcaption>
                </figure>
            @empty
                <div class="glass-card col-span-full p-6 text-slate-600">{{ __('ui.pages.gallery_empty') }}</div>
            @endforelse
        </div>
        <div class="mt-8">{{ $photos->links() }}</div>
    </section>
@endsection
