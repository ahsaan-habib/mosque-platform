@php($title = $photo->exists ? 'Edit Photo' : 'New Photo')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header"><div><p class="section-kicker">Gallery</p><h1 class="section-title">{{ $photo->exists ? 'Edit photo' : 'Create photo' }}</h1></div></div>
    <form method="POST" enctype="multipart/form-data" action="{{ $photo->exists ? route('admin.gallery-photos.update', $photo) : route('admin.gallery-photos.store') }}" class="admin-form-grid">
        @csrf
        @if($photo->exists) @method('PUT') @endif
        <div><label class="form-label">Title</label><input class="form-input" name="title" value="{{ old('title', $photo->title) }}" required></div>
        <div><label class="form-label">Sort order</label><input class="form-input" type="number" min="0" name="sort_order" value="{{ old('sort_order', $photo->sort_order ?? 0) }}"></div>
        <div><label class="form-label">Image URL</label><input class="form-input" name="image_url" value="{{ old('image_url', $photo->image_url) }}"></div>
        <div><label class="form-label">Or upload image</label><input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="image_upload" accept="image/*"></div>
        @if ($photo->resolved_image_url)
            <div class="md:col-span-2 space-y-4">
                <img src="{{ $photo->resolved_image_url }}" alt="Current image" class="h-56 w-full rounded-[1.5rem] object-cover">
                <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remove_image" value="1"> Remove current image</label>
            </div>
        @endif
        <div class="md:col-span-2"><label class="form-label">Caption</label><textarea class="form-input min-h-32" name="caption">{{ old('caption', $photo->caption) }}</textarea></div>
        <label class="flex items-center gap-3 text-sm text-slate-600 md:col-span-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $photo->exists ? $photo->is_active : true))> Active</label>
        <div class="md:col-span-2 flex gap-3"><button class="admin-button">{{ $photo->exists ? 'Save changes' : 'Create photo' }}</button></div>
    </form>
@endsection
