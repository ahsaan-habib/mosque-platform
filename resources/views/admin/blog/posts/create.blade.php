@php($title = 'Create Blog Post')
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="admin-header">
        <div>
            <a href="{{ route('admin.blog.posts.index') }}" class="text-sm text-emerald-700 hover:underline">← Blog Posts</a>
            <p class="section-kicker mt-2">Blog</p>
            <h1 class="section-title">Create New Post</h1>
            <p class="section-copy">As an admin, publishing this post will make it live immediately.</p>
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

    <form method="POST" action="{{ route('admin.blog.posts.store') }}" enctype="multipart/form-data" class="space-y-6" novalidate>
        @csrf
        @include('my-blog._form', ['post' => null, 'categories' => $categories])
    </form>
</div>
@endsection
