@props(['name'])

@php($parts = \App\Support\SiteName::parts($name))

{{--
    The mosque's name, set as two lines in two scripts rather than one run-on
    string. The Latin half takes the display weight; the Arabic half is set in
    Amiri — a naskh face, already loaded for this page — at its own size,
    because Arabic at a Latin display size reads as a caption and at Latin
    leading the descenders collide.

    A mosque with no Arabic in its name simply gets the first line, and one
    with only Arabic gets the second: nothing here assumes both exist.
--}}
<h1 {{ $attributes->merge(['class' => 'prayer-live-title site-title']) }}>
    @if ($parts['latin'])
        <span class="site-title__latin">{{ $parts['latin'] }}</span>
    @endif

    @if ($parts['latin'] && $parts['arabic'])
        {{-- A hairline between the scripts, so the eye is told they are two
             names for one place rather than one name that broke. --}}
        <span class="site-title__rule" aria-hidden="true"></span>
    @endif

    @if ($parts['arabic'])
        <span class="site-title__arabic" lang="ar" dir="rtl">{{ $parts['arabic'] }}</span>
    @endif
</h1>
