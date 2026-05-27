@php($title = __('ui.nav.announcements'))
@extends('layouts.app')

@section('content')
    <section class="page-section">
        <div class="page-header">
            <p class="section-kicker">{{ __('ui.nav.announcements') }}</p>
            <h1 class="section-title">{{ __('ui.pages.announcements_title') }}</h1>
            <p class="section-copy">{{ __('ui.pages.announcements_copy') }}</p>
        </div>
        <div class="mt-10 grid gap-5 md:grid-cols-2">
            @forelse ($announcements as $announcement)
                <article class="glass-card p-6">
                    <p class="text-xs uppercase tracking-[0.35em] text-emerald-700/50">{{ $announcement->publish_date->format('d M Y') }}</p>
                    <h2 class="mt-4 text-2xl font-semibold">{{ $announcement->localized('title') }}</h2>
                    <p class="mt-4 text-sm leading-7 text-slate-600">{{ $announcement->localized('summary') }}</p>
                    @if ($announcement->localized('content'))
                        <p class="mt-4 text-sm leading-7 text-slate-500">{{ $announcement->localized('content') }}</p>
                    @endif
                    <x-share-actions
                        class="mt-5"
                        :title="$announcement->localized('title')"
                        :summary="$announcement->localized('summary')"
                        :content="$announcement->localized('content')"
                        :url="request()->url()"
                        :label="__('ui.share.share_announcement')"
                    />
                    @if ($announcement->resolved_attachment_url)
                        <a href="{{ $announcement->resolved_attachment_url }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex rounded-full border border-emerald-200 bg-white px-4 py-2 text-sm font-medium text-emerald-700 transition hover:border-emerald-300 hover:bg-emerald-50">
                            {{ $announcement->attachment_name ?: __('ui.common.open_attachment') }}
                        </a>
                    @endif
                </article>
            @empty
                <div class="glass-card col-span-full p-6 text-slate-600">{{ __('ui.pages.announcements_empty') }}</div>
            @endforelse
        </div>
        <div class="mt-8">{{ $announcements->links() }}</div>
    </section>
@endsection
