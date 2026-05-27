<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class GalleryPhotoController extends Controller
{
    public function index(Request $request)
    {
        $photos = GalleryPhoto::query()->orderBy('sort_order')->latest()->get();

        return view('admin.gallery.index', [
            'photos' => $photos,
        ]);
    }

    public function create()
    {
        return redirect()->route('admin.gallery-photos.index')->with('status', 'Use the gallery cards below to add a new photo.');
    }

    public function store(Request $request)
    {
        GalleryPhoto::query()->create($this->validatedData($request));

        return redirect()->route('admin.gallery-photos.index')->with('status', 'Photo created.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.gallery-photos.index');
    }

    public function edit(GalleryPhoto $gallery_photo)
    {
        return redirect()->route('admin.gallery-photos.index')->with('status', 'Edit the photo directly from the gallery cards.');
    }

    public function update(Request $request, GalleryPhoto $gallery_photo)
    {
        $gallery_photo->update($this->validatedData($request));

        return back()->with('status', 'Photo updated.');
    }

    public function inlineUpdate(Request $request, GalleryPhoto $gallery_photo)
    {
        $data = $request->validate([
            'title_fi' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'caption_fi' => ['nullable', 'string'],
            'caption_en' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $gallery_photo->update([
            'title' => $data['title_fi'],
            'title_fi' => $data['title_fi'],
            'title_en' => $data['title_en'] ?? null,
            'caption' => $data['caption_fi'] ?? null,
            'caption_fi' => $data['caption_fi'] ?? null,
            'caption_en' => $data['caption_en'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Gallery photo updated inline.');
    }

    public function move(Request $request, GalleryPhoto $gallery_photo)
    {
        $validated = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        $comparison = $validated['direction'] === 'up' ? '<' : '>';
        $direction = $validated['direction'] === 'up' ? 'desc' : 'asc';

        $swap = GalleryPhoto::query()
            ->where('id', '!=', $gallery_photo->id)
            ->where('sort_order', $comparison, $gallery_photo->sort_order)
            ->orderBy('sort_order', $direction)
            ->first();

        if ($swap) {
            $currentOrder = $gallery_photo->sort_order;
            $gallery_photo->update(['sort_order' => $swap->sort_order]);
            $swap->update(['sort_order' => $currentOrder]);
        }

        return back()->with('status', 'Gallery order updated.');
    }

    public function resequence()
    {
        $photos = GalleryPhoto::query()->orderBy('sort_order')->orderBy('id')->get();

        foreach ($photos as $index => $photo) {
            $photo->update(['sort_order' => ($index + 1) * 10]);
        }

        return back()->with('status', 'Gallery order compacted for easier sorting.');
    }

    public function destroy(GalleryPhoto $gallery_photo)
    {
        if ($gallery_photo->image_path) {
            Storage::disk('public')->delete($gallery_photo->image_path);
        }

        $gallery_photo->delete();

        return redirect()->route('admin.gallery-photos.index')->with('status', 'Photo deleted.');
    }

    protected function validatedData(Request $request): array
    {
        $data = $request->validate([
            'title_fi' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'caption_fi' => ['nullable', 'string'],
            'caption_en' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url'],
            'image_upload' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        $data['title'] = $data['title_fi'];
        $data['caption'] = $data['caption_fi'] ?? null;

        $existingPath = $request->route('gallery_photo')?->image_path;
        $existingUrl = $request->route('gallery_photo')?->image_url;

        if ($request->boolean('remove_image') && $existingPath) {
            Storage::disk('public')->delete($existingPath);
            $existingPath = null;
        }

        if ($request->boolean('remove_image')) {
            $existingUrl = null;
        }

        if ($request->hasFile('image_upload')) {
            if ($existingPath) {
                Storage::disk('public')->delete($existingPath);
            }

            $data['image_path'] = $request->file('image_upload')->store('gallery', 'public');
            $data['image_url'] = null;
        } elseif (! empty($data['image_url'])) {
            if ($existingPath) {
                Storage::disk('public')->delete($existingPath);
            }

            $data['image_path'] = null;
        } else {
            $data['image_path'] = $existingPath;
            $data['image_url'] = $existingUrl;
        }

        if (! $data['image_url'] && ! $data['image_path']) {
            throw ValidationException::withMessages([
                'image_url' => 'Provide an image URL or upload an image.',
            ]);
        }

        return $data;
    }
}
