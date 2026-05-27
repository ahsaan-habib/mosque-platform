@php($title = $page->localized('title'))
@extends('layouts.app')

@section('content')
    <section class="relative overflow-hidden">
        <div class="site-container mx-auto grid gap-10 px-6 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:py-20">
            <div class="space-y-6">
                <p class="section-kicker">{{ $page->slug }}</p>
                <div class="space-y-4">
                    <h1 class="font-display text-5xl font-semibold leading-tight md:text-6xl">{{ $page->localized('hero_title') ?: $page->localized('title') }}</h1>
                    @if ($page->localized('hero_subtitle'))
                        <p class="max-w-3xl text-lg leading-8 text-slate-600">{{ $page->localized('hero_subtitle') }}</p>
                    @endif
                    @if ($page->localized('excerpt'))
                        <p class="max-w-3xl text-base leading-8 text-slate-500">{{ $page->localized('excerpt') }}</p>
                    @endif
                </div>
                @if ($page->localized('primary_cta_text') || $page->localized('secondary_cta_text'))
                    <div class="flex flex-wrap gap-4">
                        @if ($page->localized('primary_cta_text') && $page->primary_cta_link)
                            <a href="{{ $page->primary_cta_link }}" class="rounded-full bg-emerald-700 px-6 py-3 font-medium text-white transition hover:-translate-y-0.5 hover:bg-emerald-800">
                                {{ $page->localized('primary_cta_text') }}
                            </a>
                        @endif
                        @if ($page->localized('secondary_cta_text') && $page->secondary_cta_link)
                            <a href="{{ $page->secondary_cta_link }}" class="rounded-full border border-emerald-200 bg-white px-6 py-3 font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50">
                                {{ $page->localized('secondary_cta_text') }}
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            @if ($page->resolved_hero_image_url)
                <div class="reveal overflow-hidden rounded-[2rem] border border-emerald-900/10 bg-white p-3 shadow-[0_26px_70px_rgba(15,23,42,0.08)]">
                    <img src="{{ $page->resolved_hero_image_url }}" alt="{{ $page->localized('title') }}" class="h-full min-h-[320px] w-full rounded-[1.5rem] object-cover">
                </div>
            @endif
        </div>
    </section>

    @if ($page->localized('body'))
        <section class="mx-auto max-w-5xl px-6 pb-14">
            <div class="glass-card p-8 md:p-10">
                <div class="prose max-w-none">
                    {!! $page->localized('body') !!}
                </div>
            </div>
        </section>
    @endif
@endsection
