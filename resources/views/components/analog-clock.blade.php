@props(['class' => ''])

{{--
    A live analog face for the current-time card.

    Ticks and hands are drawn once as SVG and only rotated afterwards, so the
    thing that runs every second is three transform writes rather than a
    re-render — this sits on a screen that is left on all day.

    It reads the viewer's own clock, exactly as the digital time beside it
    does, so the two can never disagree.
--}}

<svg class="pc-clock {{ $class }}" viewBox="0 0 100 100" role="img"
    aria-label="{{ __('ui.common.current_time') }}" data-analog-clock>

    <circle class="pc-clock__face" cx="50" cy="50" r="46" />

    {{-- Sixty ticks, every fifth one long: the minute marks give the face its
         texture at a distance, and the hour marks give it its reading. --}}
    <g class="pc-clock__ticks">
        @for ($i = 0; $i < 60; $i++)
            @php($isHour = $i % 5 === 0)
            <line class="pc-clock__tick {{ $isHour ? 'pc-clock__tick--hour' : '' }}"
                x1="50" y1="{{ $isHour ? 9 : 11 }}" x2="50" y2="{{ $isHour ? 17 : 13.5 }}"
                transform="rotate({{ $i * 6 }} 50 50)" />
        @endfor
    </g>

    <g class="pc-clock__hand pc-clock__hand--hour" data-clock-hour>
        <line x1="50" y1="54" x2="50" y2="27" />
    </g>
    <g class="pc-clock__hand pc-clock__hand--minute" data-clock-minute>
        <line x1="50" y1="56" x2="50" y2="17" />
    </g>
    <g class="pc-clock__hand pc-clock__hand--second" data-clock-second>
        <line x1="50" y1="60" x2="50" y2="15" />
    </g>

    <circle class="pc-clock__pin" cx="50" cy="50" r="2.6" />
</svg>

<script>
    (() => {
        const clocks = Array.from(document.querySelectorAll('[data-analog-clock]'));

        if (!clocks.length || window.__pcAnalogClock) {
            return;
        }

        // One loop for every face on the page: two clocks ticking on separate
        // intervals drift apart within a minute of being watched.
        window.__pcAnalogClock = true;

        const hands = clocks.map((clock) => ({
            hour: clock.querySelector('[data-clock-hour]'),
            minute: clock.querySelector('[data-clock-minute]'),
            second: clock.querySelector('[data-clock-second]'),
        }));

        const turn = (el, degrees) => {
            if (el) {
                el.setAttribute('transform', `rotate(${degrees} 50 50)`);
            }
        };

        const tick = () => {
            const now = new Date();
            const seconds = now.getSeconds();
            const minutes = now.getMinutes() + (seconds / 60);
            // The hour hand creeps with the minutes rather than jumping on the
            // hour, which is what makes a face readable between the numbers.
            const hours = (now.getHours() % 12) + (minutes / 60);

            hands.forEach((hand) => {
                turn(hand.hour, hours * 30);
                turn(hand.minute, minutes * 6);
                turn(hand.second, seconds * 6);
            });
        };

        tick();
        window.setInterval(tick, 1000);
    })();
</script>
