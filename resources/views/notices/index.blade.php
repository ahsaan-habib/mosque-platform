@php($title = __('ui.nav.notices'))
@extends('layouts.app')

@section('content')
    <section class="page-section">
        <div class="page-header">
            <p class="section-kicker">{{ __('ui.nav.notices') }}</p>
            <h1 class="section-title">{{ __('ui.pages.notices_title') }}</h1>
            <p class="section-copy">{{ __('ui.pages.notices_copy') }}</p>
        </div>
        <div class="mt-10 grid gap-5">
            @forelse ($notices as $notice)
                <article class="glass-card p-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                        <div>
                            <h2 class="text-2xl font-semibold">{{ $notice->localized('title') }}</h2>
                            <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-600">{{ $notice->localized('summary') }}</p>
                            @if ($notice->localized('content'))
                                <p class="mt-4 text-sm leading-7 text-slate-500">{{ $notice->localized('content') }}</p>
                            @endif
                            <x-share-actions
                                class="mt-5"
                                :title="$notice->localized('title')"
                                :summary="$notice->localized('summary')"
                                :content="$notice->localized('content')"
                                :url="request()->url()"
                                :label="__('ui.share.share_notice')"
                            />
                            @if ($notice->resolved_attachment_url)
                                <a href="{{ $notice->resolved_attachment_url }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex rounded-full border border-emerald-200 bg-white px-4 py-2 text-sm font-medium text-emerald-700 transition hover:border-emerald-300 hover:bg-emerald-50">
                                    {{ $notice->attachment_name ?: __('ui.common.open_attachment') }}
                                </a>
                            @endif
                        </div>
                        <div class="shrink-0 rounded-2xl border border-emerald-900/10 bg-emerald-50 px-4 py-3 text-sm text-slate-500">
                            <p>{{ __('ui.common.published', ['date' => $notice->publish_date->format('d M Y')]) }}</p>
                            @if ($notice->expires_at)
                                <p class="mt-1">{{ __('ui.common.expires', ['date' => $notice->expires_at->format('d M Y')]) }}</p>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="glass-card p-6 text-slate-600">{{ __('ui.pages.notices_empty') }}</div>
            @endforelse
        </div>
        <div class="mt-8">{{ $notices->links() }}</div>
    </section>
@endsection
