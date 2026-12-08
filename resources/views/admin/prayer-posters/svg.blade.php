@php
    $x = $dimensions['margin'];
    $headerY = $dimensions['top_offset'];
    $headerHeight = $dimensions['header_height'];
    $rowHeight = $dimensions['row_height'];
    $currentX = $x;
    $isFinnishWeekday = ($displayOptions['day_label_weekday_language'] ?? 'arabic') === 'finnish';
    $weekdayFontFamily = $isFinnishWeekday
        ? "'Outfit', ui-sans-serif, system-ui, sans-serif"
        : "'Amiri', Georgia, 'Times New Roman', serif";
    $frameInset = 22;
    $frameX = $dimensions['margin'] - $frameInset;
    $frameY = 24;
    $frameWidth = $dimensions['width'] - ($dimensions['margin'] - $frameInset) * 2;
    $frameHeight = $dimensions['height'] - 48;
    $contentRight = $dimensions['width'] - $dimensions['margin'];
    $posterFramePath = public_path('branding/golden frame with islamic.jpg');
    $posterFrameImage = null;

    if (is_file($posterFramePath)) {
        $posterFrameImage = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($posterFramePath));
    }
@endphp
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {{ $dimensions['width'] }} {{ $dimensions['height'] }}" role="img"
    aria-labelledby="poster-title" data-poster-svg="">
    <defs>
        <linearGradient id="poster-bg-glow" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#ffffff" />
            <stop offset="55%" stop-color="#fffdf8" />
            <stop offset="100%" stop-color="#f7f4ec" />
        </linearGradient>
        <filter id="soft-blur" x="-20%" y="-20%" width="140%" height="140%">
            <feGaussianBlur stdDeviation="7" />
        </filter>
        <pattern id="frame-arch-pattern" x="0" y="0" width="52" height="26" patternUnits="userSpaceOnUse">
            <path d="M0 26 Q13 4 26 26 T52 26" fill="none" stroke="#b88a44" stroke-width="1.1"
                stroke-opacity="0.22" />
        </pattern>
        <pattern id="frame-star-pattern" x="0" y="0" width="48" height="48" patternUnits="userSpaceOnUse">
            <path d="M24 6 L28 18 L40 24 L28 30 L24 42 L20 30 L8 24 L20 18 Z" fill="none" stroke="#234034"
                stroke-width="1" stroke-opacity="0.08" />
            <circle cx="24" cy="24" r="3" fill="#b88a44" fill-opacity="0.08" />
        </pattern>
    </defs>
    <rect width="100%" height="100%" fill="url(#poster-bg-glow)" />
    @if ($posterFrameImage)
        <image href="{{ $posterFrameImage }}" x="0" y="0" width="{{ $dimensions['width'] }}" height="353"
            preserveAspectRatio="xMidYMin slice" opacity="0.98" />
    @endif
    <rect x="0" y="0" width="{{ $dimensions['width'] }}" height="344" fill="#ffffff" fill-opacity="0.12" />
    <ellipse cx="620" cy="176" rx="382" ry="108" fill="#ffffff" fill-opacity="0.92"
        filter="url(#soft-blur)" />
    <rect x="52" y="84" width="1136" height="976" rx="34" ry="34" fill="#ffffff"
        fill-opacity="0.20" />
    <rect x="{{ $frameX }}" y="{{ $frameY + $frameHeight - 34 }}" width="{{ $frameWidth }}" height="34"
        rx="18" ry="18" fill="url(#frame-arch-pattern)"
        transform="rotate(180 {{ $dimensions['width'] / 2 }} {{ $frameY + $frameHeight - 17 }})" />
    <rect x="12" y="56" width="34" height="{{ $dimensions['height'] - 112 }}" rx="17" ry="17"
        fill="url(#frame-star-pattern)" />
    <rect x="{{ $dimensions['width'] - 46 }}" y="56" width="34" height="{{ $dimensions['height'] - 112 }}"
        rx="17" ry="17" fill="url(#frame-star-pattern)" />
    <rect x="{{ $frameX + 2 }}" y="{{ $frameY + 52 }}" width="{{ $frameWidth - 4 }}"
        height="{{ $frameHeight - 94 }}" rx="24" ry="24" fill="none" stroke="#e7ece5"
        stroke-width="1" />
    <title id="poster-title">{{ $template->title }}</title>

    <text x="{{ $dimensions['width'] / 2 }}" y="122" text-anchor="middle" font-size="40"
        font-family="'Cormorant Garamond', Georgia, serif" font-weight="700" letter-spacing="0.35"
        fill="{{ $textColors['title'] }}" data-poster-text="title">
        {{ $template->title }}
    </text>

    @if ($template->subtitle)
        <text x="{{ $dimensions['width'] / 2 }}" y="155" text-anchor="middle" font-size="22"
            font-family="'Outfit', ui-sans-serif, system-ui, sans-serif" font-weight="500" letter-spacing="0.18"
            fill="{{ $textColors['subtitle'] }}" data-poster-text="subtitle">
            {{ $template->subtitle }}
        </text>
    @endif

    @if ($template->location_text)
        <text x="{{ $dimensions['width'] / 2 }}" y="178" text-anchor="middle" font-size="22"
            font-family="'Cormorant Garamond', Georgia, serif" font-weight="600"
            fill="{{ $textColors['location_text'] }}" data-poster-text="location_text">
            {{ $template->location_text }}
        </text>
    @endif

    @if ($template->date_text)
        <text x="{{ $dimensions['width'] / 2 }}" y="202" text-anchor="middle" font-size="24"
            font-family="'Cormorant Garamond', Georgia, serif" font-weight="700"
            fill="{{ $textColors['date_text'] }}" data-poster-text="date_text">
            {{ $template->date_text }}
        </text>
    @endif

    @foreach ($columns as $column)
        @php
            $headerFontSize = $column['render_width'] < 110 ? 15 : ($column['render_width'] < 140 ? 17 : 20);
            // A long label ("Maghrib / Iftar") shrinks to fit its column rather than spill over.
            $headerFontSize = min($headerFontSize, (int) floor(($column['render_width'] - 14) * 1.75 / max(1, mb_strlen($column['label']))));
            $headerTextY = $headerY + ($headerFontSize >= 20 ? 36 : 35);
        @endphp
        <rect x="{{ $currentX }}" y="{{ $headerY }}" width="{{ $column['render_width'] }}"
            height="{{ $headerHeight }}" rx="10" ry="10"
            fill="{{ $template->header_background_color }}" stroke="{{ $template->border_color }}"
            stroke-width="1.2" />
        <rect x="{{ $currentX + 1.5 }}" y="{{ $headerY + 1.5 }}" width="{{ $column['render_width'] - 3 }}"
            height="9" rx="8" ry="8" fill="#ffffff" fill-opacity="0.14" />
        <text x="{{ $currentX + $column['render_width'] / 2 }}" y="{{ $headerTextY }}" text-anchor="middle"
            font-size="{{ $headerFontSize }}" font-family="'Outfit', ui-sans-serif, system-ui, sans-serif"
            font-weight="700" letter-spacing="0.2" fill="{{ $template->header_text_color }}"
            data-column-header="{{ $column['key'] }}" data-column-default-label="{{ $column['label'] }}"
            data-auto-primary-month="{{ $autoMonthLabels['primary'] ?? '' }}"
            data-auto-secondary-month="{{ $autoMonthLabels['secondary'] ?? '' }}">
            {{ $column['label'] }}
        </text>

        @foreach ($rows as $index => $row)
            @php
                $rowY = $headerY + $headerHeight + $index * $rowHeight + 5;
                $value = $row['values'][$column['key']] ?? '';
                $fontSize =
                    $column['render_width'] < 110
                        ? 15
                        : (in_array($column['key'], ['day_label', 'notes', 'special_label'], true)
                            ? 17
                            : 19);
                $color = $column['accent'] ? $template->accent_text_color : $template->body_text_color;
                $presentation = $row['presentation'] ?? [];
                $isFriday = (bool) ($presentation['is_friday'] ?? false);
                $rowBoxY = $headerY + $headerHeight + $index * $rowHeight;
                $rowFill = $isFriday ? '#f7f0df' : ($index % 2 === 0 ? '#fffefd' : '#f6f8f4');
                $compactParts = $presentation['day_label_compact_parts'] ?? [];
                $prefix = trim((string) ($compactParts['prefix'] ?? ''));
                $hasPrefix = $prefix !== '';
                $prefixX = $currentX + 8;
                $hijriX = $currentX + ($hasPrefix ? 52 : 34);
                $separatorX = $currentX + $column['render_width'] - 52;
                $gregorianX = $currentX + $column['render_width'] - 24;
                $weekdayX = $isFinnishWeekday ? $separatorX - 18 : $currentX + $column['render_width'] / 2;
                $weekdayAnchor = $isFinnishWeekday ? 'end' : 'middle';
                $weekdayFontSize = $isFinnishWeekday ? 13 : 17;
            @endphp
            <rect x="{{ $currentX }}" y="{{ $rowBoxY + 1.5 }}" width="{{ $column['render_width'] }}"
                height="{{ $rowHeight - 5 }}" rx="9" ry="9" fill="{{ $rowFill }}"
                stroke="{{ $template->border_color }}" stroke-opacity="0.62" stroke-width="0.9" />
            <rect x="{{ $currentX + 1.5 }}" y="{{ $rowBoxY + 3 }}" width="{{ $column['render_width'] - 3 }}"
                height="8" rx="6" ry="6" fill="#ffffff"
                fill-opacity="{{ $isFriday ? '0.24' : '0.48' }}" />
            @if ($isFriday)
                <rect x="{{ $currentX + 2 }}" y="{{ $rowBoxY + 2.5 }}" width="4" height="{{ $rowHeight - 7 }}"
                    rx="2" ry="2" fill="{{ $displayOptions['day_label_friday_color'] }}"
                    fill-opacity="0.6" />
            @endif
            @if ($column['key'] === 'day_label')
                @if ($displayOptions['day_label_layout'] === 'hijri_miladi_compact')
                    <g data-day-label-row="{{ $index }}" data-day-label-mode="compact"
                        data-hijri-month-name="{{ $presentation['hijri_month_name'] ?? '' }}"
                        data-is-friday-row="{{ $isFriday ? '1' : '0' }}">
                        @if ($hasPrefix)
                            <text x="{{ $prefixX }}" y="{{ $rowY + 21 }}" text-anchor="start" font-size="11"
                                font-family="'Outfit', ui-sans-serif, system-ui, sans-serif" font-weight="800"
                                fill="{{ $isFriday ? $displayOptions['day_label_friday_color'] : $displayOptions['day_label_weekday_color'] }}"
                                data-day-label-part="prefix" data-is-friday="{{ $isFriday ? '1' : '0' }}">
                                {{ \Illuminate\Support\Str::limit($prefix, 5, '') }}
                            </text>
                        @endif
                        <text x="{{ $hijriX }}" y="{{ $rowY + 21 }}" text-anchor="middle" font-size="17"
                            font-family="'Outfit', ui-sans-serif, system-ui, sans-serif" font-weight="700"
                            fill="{{ $displayOptions['day_label_hijri_day_color'] }}"
                            data-day-label-part="hijri-day">
                            {{ $compactParts['hijri_day'] ?? '' }}
                        </text>
                        <text x="{{ $weekdayX }}" y="{{ $rowY + 21 }}" text-anchor="{{ $weekdayAnchor }}"
                            font-size="{{ $weekdayFontSize }}" font-family="{{ $weekdayFontFamily }}"
                            font-weight="700"
                            fill="{{ $isFriday ? $displayOptions['day_label_friday_color'] : $displayOptions['day_label_weekday_color'] }}"
                            data-day-label-part="weekday" data-is-friday="{{ $isFriday ? '1' : '0' }}">
                            {{ $compactParts['weekday'] ?? '' }}
                        </text>
                        <text x="{{ $separatorX }}" y="{{ $rowY + 21 }}" text-anchor="middle" font-size="16"
                            font-family="'Outfit', ui-sans-serif, system-ui, sans-serif" font-weight="700"
                            fill="{{ $isFriday ? $displayOptions['day_label_friday_gregorian_day_color'] : $displayOptions['day_label_gregorian_day_color'] }}"
                            data-day-label-part="separator" data-is-friday="{{ $isFriday ? '1' : '0' }}">
                            -
                        </text>
                        <text x="{{ $gregorianX }}" y="{{ $rowY + 21 }}" text-anchor="middle" font-size="17"
                            font-family="'Outfit', ui-sans-serif, system-ui, sans-serif" font-weight="700"
                            fill="{{ $isFriday ? $displayOptions['day_label_friday_gregorian_day_color'] : $displayOptions['day_label_gregorian_day_color'] }}"
                            data-day-label-part="gregorian-day" data-is-friday="{{ $isFriday ? '1' : '0' }}">
                            {{ $compactParts['gregorian_day'] ?? '' }}
                        </text>
                    </g>
                @else
                    <text x="{{ $currentX + $column['render_width'] / 2 }}" y="{{ $rowY + 21 }}"
                        text-anchor="middle" font-size="{{ $fontSize }}"
                        font-family="'Outfit', ui-sans-serif, system-ui, sans-serif" font-weight="700"
                        fill="{{ $color }}">
                        {{ \Illuminate\Support\Str::limit($value, 20, '') }}
                    </text>
                @endif
            @else
                <text x="{{ $currentX + $column['render_width'] / 2 }}" y="{{ $rowY + 21 }}" text-anchor="middle"
                    font-size="{{ $fontSize }}" font-family="'Outfit', ui-sans-serif, system-ui, sans-serif"
                    font-weight="700" fill="{{ $color }}">
                    {{ \Illuminate\Support\Str::limit($value, $column['key'] === 'notes' ? 34 : 20, '') }}
                </text>
            @endif
        @endforeach

        @php($currentX += $column['render_width'] + 6)
    @endforeach

    @if ($template->footer_text)
        <text x="{{ $dimensions['width'] / 2 }}" y="{{ $dimensions['height'] - 24 }}" text-anchor="middle"
            font-size="18" font-family="'Outfit', ui-sans-serif, system-ui, sans-serif" font-weight="500"
            fill="{{ $textColors['footer_text'] }}" data-poster-text="footer_text">
            {{ $template->footer_text }}
        </text>
    @endif
</svg>
