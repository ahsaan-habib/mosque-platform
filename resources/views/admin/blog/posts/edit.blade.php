@php($title = 'Edit Post — ' . $post->title)
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="admin-header">
        <div>
            <a href="{{ route('admin.blog.posts.show', $post) }}" class="text-sm text-emerald-700 hover:underline">← Back to Post</a>
            <p class="section-kicker mt-2">Blog</p>
            <h1 class="section-title">Edit Post</h1>
            <p class="section-copy">Editing as admin — saving will publish the post (or keep it as draft if you choose Save Draft).</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-300/40 bg-rose-50 px-5 py-4 text-sm text-rose-800">
            <p class="font-semibold mb-2">Please fix the following:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.blog.posts.update-content', $post) }}" enctype="multipart/form-data" class="space-y-6" novalidate>
        @csrf
        @method('PATCH')
        @include('my-blog._form', ['post' => $post, 'categories' => $categories])
    </form>
</div>
@endsection
