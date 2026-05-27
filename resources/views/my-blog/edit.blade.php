@php($title = 'Edit Article')
@extends('layouts.app')

@section('content')
<section class="site-container mx-auto px-6 py-12">
    <div class="mx-auto max-w-4xl">
        <div class="mb-8">
            <a href="{{ route('my-blog.index') }}" class="text-sm text-emerald-700 hover:underline">← My Articles</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="section-title">Edit Article</h1>
                @php($colors = ['draft' => 'slate', 'pending' => 'amber', 'published' => 'emerald', 'rejected' => 'rose'])
                <span class="inline-block rounded-full bg-{{ $colors[$post->status] ?? 'slate' }}-100 px-3 py-1 text-xs font-semibold text-{{ $colors[$post->status] ?? 'slate' }}-700">
                    {{ $post->status_label }}
                </span>
            </div>
            @if ($post->status === 'rejected' && $post->rejection_reason)
                <div class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    ⚠ Rejection reason: {{ $post->rejection_reason }}. Update and resubmit.
                </div>
            @endif
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-300/40 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                <p class="font-semibold mb-2">Please fix the following:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('my-blog.update', $post) }}" enctype="multipart/form-data" class="space-y-6" novalidate>
            @csrf @method('PUT')
            @include('my-blog._form', ['post' => $post, 'categories' => $categories])
        </form>
    </div>
</section>
@endsection
