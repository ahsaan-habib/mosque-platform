@php($title = 'Write an Article')
@extends('layouts.app')

@section('content')
<section class="site-container mx-auto px-6 py-12">
    <div class="mx-auto max-w-4xl">
        <div class="mb-8">
            <a href="{{ route('my-blog.index') }}" class="text-sm text-emerald-700 hover:underline">← My Articles</a>
            <h1 class="section-title mt-2">Write an Article</h1>
            <p class="section-copy">Your article will be reviewed before going live. Drafts are saved privately and never published until you submit.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-300/40 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                <p class="font-semibold mb-2">Please fix the following:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('my-blog.store') }}" enctype="multipart/form-data" class="space-y-6" novalidate>
            @csrf
            @include('my-blog._form', ['post' => null, 'categories' => $categories])
        </form>
    </div>
</section>
@endsection
