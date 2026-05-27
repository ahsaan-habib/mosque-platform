@props([
    'compact'  => false,
    'noLabel'  => false,
    'class'    => '',
])

@php
    use App\Http\Middleware\SetLocale;

    $currentLocale = app()->getLocale();
    $supportedLocales = SetLocale::supportedLocales();
    $targetUrl = url()->current();

    if (request()->getQueryString()) {
        $targetUrl .= '?' . request()->getQueryString();
    }
@endphp

@if(count($supportedLocales) > 1)
<div {{ $attributes->class(['language-switcher', 'language-switcher--compact' => $compact, $class]) }}>
    @unless($noLabel)
    <span class="language-switcher__label">{{ __('ui.locale_switch') }}</span>
    @endunless
    <div class="language-switcher__actions">
        @foreach ($supportedLocales as $locale)
            <form method="POST" action="{{ route('language.switch') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ $locale }}">
                <input type="hidden" name="redirect_to" value="{{ $targetUrl }}">
                <button
                    type="submit"
                    class="language-switcher__button {{ $currentLocale === $locale ? 'is-active' : '' }}"
                    aria-pressed="{{ $currentLocale === $locale ? 'true' : 'false' }}"
                    aria-label="{{ __('ui.locale_switch_to', ['language' => __('ui.locale_name', [], $locale)]) }}"
                >
                    {{ strtoupper($locale) }}
                </button>
            </form>
        @endforeach
    </div>
</div>
@endif
