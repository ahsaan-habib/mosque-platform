{{-- Shared form partial for create/edit blog post --}}
<div class="glass-card p-7 space-y-6">

    {{-- Title --}}
    <div>
        <label class="form-label" for="title">Title <span class="text-rose-500">*</span></label>
        <input id="title" class="form-input text-lg font-semibold" type="text" name="title"
            value="{{ old('title', $post?->title) }}" required maxlength="200"
            placeholder="Write a compelling title…">
    </div>

    {{-- Category --}}
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label class="form-label" for="category">Category</label>
            <select id="category" name="blog_category_id" class="form-input">
                <option value="">— No category —</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('blog_category_id', $post?->blog_category_id) == $cat->id)>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 hover:border-emerald-300 transition w-full">
                <input type="checkbox" name="allow_comments" value="1"
                    class="h-4 w-4 rounded border-slate-300"
                    @checked(old('allow_comments', $post?->allow_comments ?? true))>
                <span class="text-sm text-slate-700">Allow comments on this article</span>
            </label>
        </div>
    </div>

    {{-- Featured image --}}
    <div>
        <label class="form-label" for="featured_image">Featured Image (optional)</label>
        @if ($post?->featured_image_url)
            <div class="mb-3 flex items-center gap-4">
                <img src="{{ $post->featured_image_url }}" alt="Current image"
                    class="h-24 w-36 rounded-xl object-cover border border-slate-200">
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1"> Remove image
                </label>
            </div>
        @endif
        <input id="featured_image" class="form-input file:mr-4 file:rounded-full file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-800"
            type="file" name="featured_image" accept="image/*">
        <p class="mt-1 text-xs text-slate-400">Max 3 MB. Recommended ratio 16:9.</p>
    </div>

    {{-- Excerpt --}}
    <div>
        <label class="form-label" for="excerpt">Short Excerpt (optional)</label>
        <textarea id="excerpt" class="form-input min-h-[80px]" name="excerpt" maxlength="500"
            placeholder="A short summary shown in listing pages. Auto-generated if left blank.">{{ old('excerpt', $post?->excerpt) }}</textarea>
    </div>

</div>

{{-- Content editor --}}
<div class="glass-card p-7">
    <label class="form-label text-base font-semibold" for="content-editor">Article Content <span class="text-rose-500">*</span></label>
    <p class="text-xs text-slate-400 mb-4">Use the toolbar to format your text. Images, links, headings, lists, and quotes are all supported.</p>

    <x-admin.tiptap-editor
        name="content"
        label=""
        :value="old('content', $post?->content ?? '')"
        placeholder="Start writing your article here…"
        :class="'!col-span-full md:!col-span-full'"
    />
</div>

{{-- SEO / Advanced --}}
<details class="glass-card overflow-hidden">
    <summary class="cursor-pointer px-7 py-5 font-medium text-slate-700 hover:bg-slate-50 flex items-center justify-between select-none transition list-none">
        <span>⚙ SEO & Advanced Settings</span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 text-slate-400 transition group-open:rotate-180">
            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/>
        </svg>
    </summary>
    <div class="border-t border-slate-100 px-7 pb-7 pt-5">
        <div>
            <label class="form-label" for="meta-desc">Meta Description (SEO)</label>
            <textarea id="meta-desc" class="form-input min-h-[70px]" name="meta_description" maxlength="160"
                placeholder="A concise description for search engines (max 160 characters).">{{ old('meta_description', $post?->meta_description) }}</textarea>
            <p class="mt-1 text-xs text-slate-400" id="meta-count">0/160</p>
        </div>
    </div>
</details>

{{-- Action buttons --}}
<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between rounded-[1.8rem] border border-emerald-900/10 bg-white p-5">
    <p class="text-xs text-slate-400 max-w-sm leading-relaxed">
        @auth
            @if (auth()->user()->is_admin)
                As an admin, your posts publish immediately.
            @else
                Submitted posts go to review before going live. Drafts are private.
            @endif
        @endauth
    </p>
    <div class="flex items-center gap-3">
        <button type="submit" name="action" value="draft"
            class="rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
            💾 Save Draft
        </button>
        <button type="submit" name="action" value="publish"
            class="rounded-full bg-emerald-700 px-6 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
            @auth
                @if (auth()->user()->is_admin) 🚀 Publish Now @else 📤 Submit for Review @endif
            @endauth
        </button>
    </div>
</div>

<script>
(function () {
    const metaArea  = document.getElementById('meta-desc');
    const metaCount = document.getElementById('meta-count');
    if (metaArea && metaCount) {
        const update = () => { metaCount.textContent = metaArea.value.length + '/160'; };
        metaArea.addEventListener('input', update);
        update();
    }
})();
</script>
