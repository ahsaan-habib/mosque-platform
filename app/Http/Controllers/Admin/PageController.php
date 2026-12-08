<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::query()->latest()->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => new Page()]);
    }

    public function store(Request $request)
    {
        $page = Page::query()->create($this->validatedData($request));

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Page created.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.pages.edit', $id);
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $page->update($this->validatedData($request, $page));

        return back()->with('status', 'Page updated.');
    }

    public function destroy(Page $page)
    {
        if ($page->hero_image_path) {
            Storage::disk('public')->delete($page->hero_image_path);
        }

        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Page removed.');
    }

    protected function validatedData(Request $request, ?Page $page = null): array
    {
        $data = $request->validate([
            'title_fi' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:pages,slug'.($page ? ','.$page->id : '')],
            'hero_title_fi' => ['required', 'string', 'max:255'],
            'hero_title_en' => ['nullable', 'string', 'max:255'],
            'hero_subtitle_fi' => ['nullable', 'string', 'max:255'],
            'hero_subtitle_en' => ['nullable', 'string', 'max:255'],
            'excerpt_fi' => ['nullable', 'string'],
            'excerpt_en' => ['nullable', 'string'],
            'body_fi' => ['nullable', 'string'],
            'body_en' => ['nullable', 'string'],
            'hero_image' => ['nullable', 'url'],
            'hero_image_upload' => ['nullable', 'image', 'max:4096'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'primary_cta_text_fi' => ['nullable', 'string', 'max:255'],
            'primary_cta_text_en' => ['nullable', 'string', 'max:255'],
            'primary_cta_link' => ['nullable', 'string', 'max:255'],
            'secondary_cta_text_fi' => ['nullable', 'string', 'max:255'],
            'secondary_cta_text_en' => ['nullable', 'string', 'max:255'],
            'secondary_cta_link' => ['nullable', 'string', 'max:255'],
            'highlights_fi' => ['nullable', 'string'],
            'highlights_en' => ['nullable', 'string'],
            'is_home' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title_fi']);
        $data['highlights_fi'] = collect(preg_split('/\r\n|\r|\n/', $data['highlights_fi'] ?? ''))->filter()->values()->all();
        $data['highlights_en'] = collect(preg_split('/\r\n|\r|\n/', $data['highlights_en'] ?? ''))->filter()->values()->all();
        $data['is_home'] = $request->boolean('is_home');
        $data['title'] = $data['title_fi'];
        $data['hero_title'] = $data['hero_title_fi'];
        $data['hero_subtitle'] = $data['hero_subtitle_fi'] ?? null;
        $data['excerpt'] = $data['excerpt_fi'] ?? null;
        $data['body'] = $data['body_fi'] ?? null;
        $data['primary_cta_text'] = $data['primary_cta_text_fi'] ?? null;
        $data['secondary_cta_text'] = $data['secondary_cta_text_fi'] ?? null;
        $data['highlights'] = $data['highlights_fi'];

        if ($data['is_home']) {
            Page::query()->where('is_home', true)->when($page, fn ($query) => $query->whereKeyNot($page->id))->update(['is_home' => false]);
        }

        $existingPath = $page?->hero_image_path;
        $existingUrl = $page?->hero_image;

        if ($request->boolean('remove_hero_image') && $existingPath) {
            Storage::disk('public')->delete($existingPath);
            $existingPath = null;
        }

        if ($request->boolean('remove_hero_image')) {
            // The form posts the URL field back filled in; removing must win over it.
            $existingUrl = null;
            $data['hero_image'] = null;
        }

        if ($request->hasFile('hero_image_upload')) {
            if ($existingPath) {
                Storage::disk('public')->delete($existingPath);
            }

            $data['hero_image_path'] = $request->file('hero_image_upload')->store('page-images', 'public');
            $data['hero_image'] = null;
        } elseif (! empty($data['hero_image'])) {
            if ($existingPath) {
                Storage::disk('public')->delete($existingPath);
            }

            $data['hero_image_path'] = null;
        } else {
            $data['hero_image_path'] = $existingPath;
            $data['hero_image'] = $existingUrl;
        }

        return $data;
    }
}
