@php($title = 'Gallery')
@extends('admin.layouts.app')

@section('content')
    <div class="admin-header">
        <div>
            <p class="section-kicker">Gallery</p>
            <h1 class="section-title">Manage gallery photos</h1>
            <p class="mt-2 text-sm text-slate-600">Everything is editable right here in card view, including image upload, captions, visibility, and ordering.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <form method="POST" action="{{ route('admin.gallery-photos.resequence') }}">
                @csrf
                <button class="rounded-full border border-emerald-900/10 bg-white px-4 py-3 text-sm text-slate-700">Compact Order</button>
            </form>
        </div>
    </div>

    <div class="gallery-list">
        <article class="gallery-card gallery-card--new">
            <div class="gallery-card__preview gallery-card__preview--empty">
                <div>
                    <p class="gallery-card__eyebrow">New Photo</p>
                    <h2 class="gallery-card__title">Add gallery image</h2>
                    <p class="gallery-card__hint">Paste an image URL or upload a file, then save. The new photo appears directly in this list.</p>
                </div>
            </div>
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.gallery-photos.store') }}" class="gallery-card__form">
                @csrf
                <div class="gallery-card__grid">
                    <div>
                        <label class="form-label">Title (Finnish)</label>
                        <input class="form-input" name="title_fi" value="{{ old('title_fi') }}" required>
                    </div>
                    <div>
                        <label class="form-label">Title (English)</label>
                        <input class="form-input" name="title_en" value="{{ old('title_en') }}">
                    </div>
                    <div>
                        <label class="form-label">Order</label>
                        <input class="form-input" type="number" min="0" name="sort_order" value="{{ old('sort_order', ($photos->max('sort_order') ?? 0) + 10) }}">
                    </div>
                    <label class="gallery-card__toggle">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                        <span>Visible on website</span>
                    </label>
                    <div class="gallery-card__field--full">
                        <label class="form-label">Caption (Finnish)</label>
                        <textarea class="form-input min-h-28" name="caption_fi">{{ old('caption_fi') }}</textarea>
                    </div>
                    <div class="gallery-card__field--full">
                        <label class="form-label">Caption (English)</label>
                        <textarea class="form-input min-h-28" name="caption_en">{{ old('caption_en') }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Image URL</label>
                        <input class="form-input" name="image_url" value="{{ old('image_url') }}" placeholder="https://example.com/photo.jpg">
                    </div>
                    <div>
                        <label class="form-label">Upload image</label>
                        <input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="image_upload" accept="image/*">
                    </div>
                </div>
                <div class="gallery-card__actions">
                    <button class="admin-button">Add photo</button>
                </div>
            </form>
        </article>

        @foreach ($photos as $photo)
            <article class="gallery-card" id="photo-{{ $photo->id }}">
                <div class="gallery-card__preview">
                    <img src="{{ $photo->resolved_image_url }}" alt="{{ $photo->localized('title', 'fi') }}" class="gallery-card__image">
                    <div class="gallery-card__preview-meta">
                        <p class="gallery-card__eyebrow">Photo #{{ $photo->id }}</p>
                        <h2 class="gallery-card__title">{{ $photo->localized('title', 'fi') }}</h2>
                        <p class="gallery-card__hint">{{ $photo->image_path ? 'Uploaded file' : 'External image URL' }}</p>
                    </div>
                </div>
                <div class="gallery-card__body">
                    <div class="gallery-card__topline">
                        <span class="gallery-card__source">{{ $photo->image_path ? basename($photo->image_path) : $photo->image_url }}</span>
                        <div class="gallery-card__actions gallery-card__actions--compact">
                            <form method="POST" action="{{ route('admin.gallery-photos.move', $photo) }}">
                                @csrf
                                <input type="hidden" name="direction" value="up">
                                <button class="gallery-move-button">Up</button>
                            </form>
                            <form method="POST" action="{{ route('admin.gallery-photos.move', $photo) }}">
                                @csrf
                                <input type="hidden" name="direction" value="down">
                                <button class="gallery-move-button">Down</button>
                            </form>
                            <form method="POST" action="{{ route('admin.gallery-photos.destroy', $photo) }}" onsubmit="return confirm('Delete this photo from the gallery?')">
                                @csrf
                                @method('DELETE')
                                <button class="gallery-move-button gallery-move-button--danger">Delete</button>
                            </form>
                        </div>
                    </div>
                    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.gallery-photos.update', $photo) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="gallery-card__grid">
                            <div>
                                <label class="form-label">Title (Finnish)</label>
                                <input class="form-input" name="title_fi" value="{{ old('title_fi', $photo->title_fi ?? $photo->title) }}" required>
                            </div>
                            <div>
                                <label class="form-label">Title (English)</label>
                                <input class="form-input" name="title_en" value="{{ old('title_en', $photo->title_en) }}">
                            </div>
                            <div>
                                <label class="form-label">Order</label>
                                <input class="form-input" type="number" min="0" name="sort_order" value="{{ $photo->sort_order }}">
                            </div>
                            <label class="gallery-card__toggle">
                                <input type="checkbox" name="is_active" value="1" @checked($photo->is_active)>
                                <span>Visible on website</span>
                            </label>
                        </div>
                        <div class="gallery-card__field--full">
                            <label class="form-label">Caption (Finnish)</label>
                            <textarea class="form-input min-h-28" name="caption_fi">{{ old('caption_fi', $photo->caption_fi ?? $photo->caption) }}</textarea>
                        </div>
                        <div class="gallery-card__field--full">
                            <label class="form-label">Caption (English)</label>
                            <textarea class="form-input min-h-28" name="caption_en">{{ old('caption_en', $photo->caption_en) }}</textarea>
                        </div>
                        <div>
                            <label class="form-label">Image URL</label>
                            <input class="form-input" name="image_url" value="{{ $photo->image_url }}" placeholder="https://example.com/photo.jpg">
                        </div>
                        <div>
                            <label class="form-label">Replace image</label>
                            <input class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800" type="file" name="image_upload" accept="image/*">
                        </div>
                        <label class="gallery-card__toggle">
                            <input type="checkbox" name="remove_image" value="1">
                            <span>Remove current image</span>
                        </label>
                        <div class="gallery-card__actions">
                            <button class="admin-button">Save changes</button>
                        </div>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
@endsection
