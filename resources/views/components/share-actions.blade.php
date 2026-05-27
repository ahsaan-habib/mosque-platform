@props([
    'title',
    'summary' => '',
    'content' => '',
    'url',
    'label' => null,
])

@php
    $shareText = trim($title . ($summary ? ' - ' . $summary : ''));
    $copyText = trim(implode("\n\n", array_filter([
        $title,
        $summary,
        $content,
        $url,
    ])));
    $encodedText = rawurlencode($shareText . ' ' . $url);
    $encodedUrl = rawurlencode($url);
@endphp

<div {{ $attributes->class('share-actions') }} data-share-group data-share-text="{{ $shareText }}" data-share-url="{{ $url }}" data-copy-text="{{ $copyText }}">
    <span class="share-actions__label">{{ $label ?? __('ui.share.share') }}</span>

    <a
        href="https://wa.me/?text={{ $encodedText }}"
        target="_blank"
        rel="noopener noreferrer"
        class="share-action share-action--whatsapp"
        aria-label="{{ __('ui.share.whatsapp') }}"
        title="{{ __('ui.share.whatsapp') }}"
    >
        <svg viewBox="0 0 24 24" aria-hidden="true" class="share-action__icon">
            <path d="M19.05 4.94A9.86 9.86 0 0 0 12.03 2a9.95 9.95 0 0 0-8.6 14.95L2 22l5.2-1.36A9.94 9.94 0 0 0 12.02 22h.01A9.97 9.97 0 0 0 22 12.05a9.85 9.85 0 0 0-2.95-7.11Zm-7.02 15.39h-.01a8.27 8.27 0 0 1-4.22-1.16l-.3-.18-3.09.81.83-3.01-.2-.31a8.3 8.3 0 1 1 6.99 3.85Zm4.55-6.2c-.25-.13-1.47-.73-1.7-.82-.22-.08-.38-.13-.55.13-.16.25-.63.82-.77.98-.14.17-.28.19-.53.07-.25-.12-1.05-.39-2-1.23-.73-.66-1.23-1.48-1.38-1.73-.14-.25-.02-.39.11-.52.12-.11.25-.29.37-.43.13-.15.17-.25.25-.41.08-.17.04-.32-.02-.45-.07-.13-.55-1.32-.75-1.8-.2-.48-.4-.41-.55-.42h-.47c-.16 0-.42.06-.64.31-.22.25-.84.82-.84 1.99s.86 2.31.98 2.47c.12.17 1.69 2.58 4.09 3.61.57.25 1.02.39 1.37.5.58.18 1.1.15 1.51.09.46-.07 1.47-.6 1.68-1.17.21-.57.21-1.07.15-1.17-.06-.1-.22-.16-.47-.28Z" fill="currentColor"/>
        </svg>
    </a>

    <button
        type="button"
        class="share-action share-action--messenger"
        data-share-messenger
        aria-label="{{ __('ui.share.messenger') }}"
        title="{{ __('ui.share.messenger') }}"
    >
        <svg viewBox="0 0 24 24" aria-hidden="true" class="share-action__icon">
            <path d="M12 2C6.48 2 2 6.15 2 11.28c0 2.92 1.46 5.52 3.74 7.22V22l3.22-1.77c.96.27 1.98.41 3.04.41 5.52 0 10-4.15 10-9.28S17.52 2 12 2Zm1.02 12.49-2.55-2.72-4.97 2.72 5.47-5.81 2.64 2.72 4.88-2.72-5.47 5.81Z" fill="currentColor"/>
        </svg>
    </button>

    <a
        href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}&quote={{ rawurlencode($shareText) }}"
        target="_blank"
        rel="noopener noreferrer"
        class="share-action share-action--facebook"
        aria-label="{{ __('ui.share.facebook') }}"
        title="{{ __('ui.share.facebook') }}"
    >
        <svg viewBox="0 0 24 24" aria-hidden="true" class="share-action__icon">
            <path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.75c0-.93.26-1.56 1.58-1.56H16.7V4.33c-.3-.04-1.31-.13-2.48-.13-2.45 0-4.12 1.5-4.12 4.25v2.37H7.3V14h2.8v8h3.4Z" fill="currentColor"/>
        </svg>
    </a>

    <button
        type="button"
        class="share-action share-action--copy"
        data-share-copy
        aria-label="{{ __('ui.share.copy') }}"
        title="{{ __('ui.share.copy') }}"
    >
        <svg viewBox="0 0 24 24" aria-hidden="true" class="share-action__icon">
            <path d="M16 1H6a2 2 0 0 0-2 2v12h2V3h10V1Zm3 4H10a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2Zm0 16H10V7h9v14Z" fill="currentColor"/>
        </svg>
    </button>
</div>
