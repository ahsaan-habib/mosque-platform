@php($title = __('ui.nav.donate'))
@extends('layouts.app')

@section('content')
    <section class="page-section">
        <div class="site-container mx-auto grid gap-10 lg:grid-cols-[1.05fr_0.95fr]">
            <div>
                <p class="section-kicker">{{ __('ui.donation.kicker') }}</p>
                <h1 class="section-title">{{ $siteSettings?->localized('donation_page_title') ?? __('ui.donation.page_title') }}</h1>
                <p class="section-copy">{{ $siteSettings?->localized('donation_page_text') ?? __('ui.donation.page_copy') }}</p>

                <div class="mt-8 donation-page-panel">
                    <p class="text-sm leading-7 text-slate-700">{{ $siteSettings?->localized('donation_reference_notice') ?? __('ui.donation.reference_notice') }}</p>
                    @if ($siteSettings?->donation_url)
                        <a href="{{ $siteSettings->donation_url }}" class="mt-6 inline-flex rounded-full bg-emerald-700 px-6 py-3 font-medium text-white transition hover:bg-emerald-800">{{ __('ui.common.open_online_donation') }}</a>
                    @endif
                </div>

                <div class="mt-8 grid gap-6">
                    <div class="donation-page-panel">
                        <p class="text-xs uppercase tracking-[0.32em] text-slate-500">{{ __('ui.donation.arabic_hadith') }}</p>
                        <p class="mt-4 font-arabic text-4xl leading-[1.8] text-emerald-800">{{ $siteSettings?->donation_hadith_arabic ?? 'مَا نَقَصَتْ صَدَقَةٌ مِنْ مَالٍ' }}</p>
                        <p class="mt-3 text-sm font-medium text-slate-600">{{ $siteSettings?->localized('donation_hadith_source') ?? 'Sahih Muslim' }}</p>
                    </div>
                    <div class="donation-page-panel">
                        <p class="text-xs uppercase tracking-[0.32em] text-slate-500">{{ __('ui.donation.explanation') }}</p>
                        <p class="mt-4 text-sm leading-8 text-slate-700">{{ $siteSettings?->localized('donation_tafsir') ?? __('ui.donation.tafsir') }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                @if ($siteSettings?->resolved_donation_image_url)
                    <img src="{{ $siteSettings->resolved_donation_image_url }}" alt="{{ __('ui.donation.mosque_account') }}" class="w-full rounded-[2rem] border border-white/70 bg-white shadow-[0_24px_70px_rgba(15,23,42,0.12)]">
                @endif
                <div class="donation-page-panel">
                    <p class="text-xs uppercase tracking-[0.32em] text-slate-500">{{ __('ui.donation.transfer_mention') }}</p>
                    <ul class="mt-4 space-y-3 text-sm leading-7 text-slate-700">
                        @foreach (__('ui.donation.transfer_points') as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
