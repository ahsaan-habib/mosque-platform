@php($title = __('ui.nav.events'))
@extends('layouts.app')

@section('content')
    <section class="page-section">
        <div class="page-header">
            <p class="section-kicker">{{ __('ui.nav.events') }}</p>
            <h1 class="section-title">{{ __('ui.pages.events_title') }}</h1>
            <p class="section-copy">{{ __('ui.pages.events_copy') }}</p>
        </div>
        <div class="mt-10 grid gap-5 lg:grid-cols-2">
            @forelse ($events as $event)
                <article class="glass-card p-6">
                    <p class="text-xs uppercase tracking-[0.35em] text-emerald-700/55">{{ $event->starts_at->format('d M Y') }}</p>
                    <h2 class="mt-4 text-2xl font-semibold">{{ $event->localized('title') }}</h2>
                    <p class="mt-4 text-sm leading-7 text-slate-600">{{ $event->localized('summary') }}</p>
                    @if ($event->localized('content'))
                        <p class="mt-4 text-sm leading-7 text-slate-500">{{ $event->localized('content') }}</p>
                    @endif
                    <x-share-actions
                        class="mt-5"
                        :title="$event->localized('title')"
                        :summary="$event->localized('summary')"
                        :content="$event->localized('content')"
                        :url="request()->url()"
                        :label="__('ui.share.share_event')"
                    />
                    <div class="mt-5 flex flex-wrap gap-3 text-sm text-slate-500">
                        @unless ($event->starts_at->format('H:i') === '00:00' && ! $event->ends_at)
                            <span class="rounded-full border border-emerald-900/10 px-4 py-2">{{ $event->starts_at->format('H:i') }}{{ $event->ends_at ? ' - ' . $event->ends_at->format('H:i') : '' }}</span>
                        @endunless
                        @if ($event->localized('location'))
                            <span class="rounded-full border border-emerald-900/10 px-4 py-2">{{ $event->localized('location') }}</span>
                        @endif
                        @if ($event->resolved_attachment_url)
                            <a href="{{ $event->resolved_attachment_url }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-emerald-900/10 px-4 py-2 text-emerald-700">{{ __('ui.common.download_file') }} {{ $event->attachment_name ?: __('ui.common.open_file') }}</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="glass-card col-span-full p-6 text-slate-600">{{ __('ui.pages.events_empty') }}</div>
            @endforelse
        </div>
        <div class="mt-8">{{ $events->links() }}</div>
    </section>
@endsection
