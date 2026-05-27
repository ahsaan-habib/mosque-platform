@php($title = 'Share Your Feedback')
@extends('layouts.app')

@section('content')
<section class="site-container mx-auto px-6 py-16 md:py-20">
    <div class="mx-auto max-w-2xl">
        <div class="mb-10 text-center reveal">
            <p class="section-kicker">Community Voice</p>
            <h1 class="section-title">Share Your Feedback</h1>
            <p class="section-copy max-w-lg mx-auto">Your feedback helps us improve our services, prayer experience, and community programs. All submissions are reviewed by our team.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-300/40 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                <ul class="space-y-1 list-disc pl-4">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="reveal glass-card p-8 md:p-10">
            <form method="POST" action="{{ route('feedback.store') }}" class="space-y-6" novalidate>
                @csrf

                {{-- Star rating ------------------------------------------------ --}}
                <div>
                    <label class="form-label">Overall Rating (optional)</label>
                    <div class="star-rating flex gap-2" data-star-rating>
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button"
                                class="star-btn text-3xl text-slate-300 transition hover:text-amber-400 focus:outline-none"
                                data-star="{{ $i }}" aria-label="{{ $i }} star{{ $i > 1 ? 's' : '' }}">★</button>
                        @endfor
                        <input type="hidden" name="rating" id="rating-input" value="">
                    </div>
                    <p class="mt-1 text-xs text-slate-400" id="rating-label">Click to rate</p>
                </div>

                {{-- Category ---------------------------------------------------- --}}
                <div>
                    <label class="form-label" for="category">Category</label>
                    <select id="category" name="category" class="form-input" required>
                        <option value="">Choose a topic…</option>
                        @foreach (\App\Models\Feedback::$categories as $value => $label)
                            <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Name + email ------------------------------------------------ --}}
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="form-label" for="fb-name">Your Name</label>
                        <input id="fb-name" class="form-input" type="text" name="name"
                            value="{{ old('name', auth()->user()?->name) }}" required placeholder="e.g. Ali Ahmed">
                    </div>
                    <div>
                        <label class="form-label" for="fb-email">Email (optional)</label>
                        <input id="fb-email" class="form-input" type="email" name="email"
                            value="{{ old('email', auth()->user()?->email) }}" placeholder="For follow-up only">
                    </div>
                </div>

                {{-- Message ----------------------------------------------------- --}}
                <div>
                    <label class="form-label" for="fb-message">Your Message</label>
                    <textarea id="fb-message" class="form-input min-h-[140px]" name="message"
                        required minlength="10" maxlength="2000"
                        placeholder="Please share your thoughts, suggestions, or any concerns…">{{ old('message') }}</textarea>
                    <p class="mt-1 text-xs text-slate-400">
                        <span id="char-count">0</span>/2000 characters
                    </p>
                </div>

                {{-- Privacy notice ---------------------------------------------- --}}
                <p class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 text-xs text-slate-500 leading-relaxed">
                    🔒 Your email address (if provided) is used only for responding to your feedback. We never share personal information with third parties.
                </p>

                <div class="flex justify-end gap-4">
                    <a href="{{ route('home') }}"
                        class="rounded-full border border-slate-200 px-6 py-2.5 text-sm font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit"
                        class="rounded-full bg-emerald-700 px-7 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                        Send Feedback
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
(function () {
    // Star rating
    const starBtns   = [...document.querySelectorAll('.star-btn')];
    const ratingInput = document.getElementById('rating-input');
    const ratingLabel = document.getElementById('rating-label');
    const labels      = ['Terrible', 'Poor', 'Okay', 'Good', 'Excellent'];

    let selected = 0;

    const paint = (upto) => {
        starBtns.forEach((btn, i) => {
            btn.classList.toggle('text-amber-400', i < upto);
            btn.classList.toggle('text-slate-300', i >= upto);
        });
    };

    starBtns.forEach((btn, i) => {
        btn.addEventListener('mouseenter', () => paint(i + 1));
        btn.addEventListener('mouseleave', () => paint(selected));
        btn.addEventListener('click', () => {
            selected         = i + 1;
            ratingInput.value = selected;
            ratingLabel.textContent = labels[i] || '';
            paint(selected);
        });
    });

    // Character counter
    const textarea  = document.getElementById('fb-message');
    const charCount = document.getElementById('char-count');

    if (textarea && charCount) {
        const update = () => { charCount.textContent = textarea.value.length; };
        textarea.addEventListener('input', update);
        update();
    }
})();
</script>
@endsection
