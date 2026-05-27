@props([
    'context' => 'site',
    'mode' => 'essential',
    'title' => null,
    'message' => null,
    'details' => null,
    'acceptLabel' => null,
    'rejectLabel' => null,
    'dismissLabel' => null,
])

@php
    $isConsentMode = $mode === 'consent';
    $resolvedTitle = $title ?? ($isConsentMode ? 'Your privacy choices' : 'Essential cookies in use');
    $resolvedMessage = $message ?? ($isConsentMode
        ? 'We only use optional cookies if you allow them. You can accept or reject without affecting core access to the site.'
        : 'This area uses only essential cookies for secure sign-in, session protection, and basic site operation.');
    $resolvedDetails = $details ?? ($isConsentMode
        ? 'Optional cookies may be used for analytics or embedded third-party features. They stay off unless you accept them.'
        : 'These cookies are required to keep authenticated sessions safe and help forms work reliably. Because they are necessary for the service you request, they do not rely on opt-in consent.');
@endphp

<section
    class="cookie-notice"
    data-cookie-notice
    data-cookie-context="{{ $context }}"
    data-cookie-mode="{{ $mode }}"
    role="dialog"
    aria-live="polite"
    aria-label="{{ $resolvedTitle }}"
    hidden
>
    <div class="cookie-notice__glow" aria-hidden="true"></div>
    <div class="cookie-notice__badge">Privacy</div>
    <div class="cookie-notice__content">
        <h2 class="cookie-notice__title">{{ $resolvedTitle }}</h2>
        <p class="cookie-notice__message">{{ $resolvedMessage }}</p>
        <div class="cookie-notice__details">
            <button
                type="button"
                class="cookie-notice__details-toggle"
                data-cookie-details-toggle
                aria-expanded="false"
            >
                Why this matters
            </button>
            <p class="cookie-notice__details-copy" data-cookie-details hidden>{{ $resolvedDetails }}</p>
        </div>
    </div>
    <div class="cookie-notice__actions">
        @if ($isConsentMode)
            <button type="button" class="cookie-notice__button cookie-notice__button--ghost" data-cookie-action="reject">
                {{ $rejectLabel ?? 'Reject optional cookies' }}
            </button>
            <button type="button" class="cookie-notice__button cookie-notice__button--primary" data-cookie-action="accept">
                {{ $acceptLabel ?? 'Accept optional cookies' }}
            </button>
        @else
            <button type="button" class="cookie-notice__button cookie-notice__button--primary" data-cookie-action="dismiss">
                {{ $dismissLabel ?? 'Understood' }}
            </button>
        @endif
    </div>
</section>
