@php($title = 'Blog Categories')
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="admin-header">
        <div>
            <p class="section-kicker">Blog</p>
            <h1 class="section-title">Blog Categories</h1>
            <p class="section-copy">Organize articles by topic. Categories appear in the public blog sidebar and on each post.</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_360px]">

        {{-- Category list --}}
        <div class="glass-card overflow-hidden">
            @if ($categories->isEmpty())
                <div class="p-10 text-center text-slate-500">No categories yet. Create one on the right.</div>
            @else
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-100 bg-slate-50/60">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Category</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Posts</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Order</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($categories as $cat)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">{{ $cat->icon }}</span>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $cat->name }}</p>
                                            @if ($cat->description)
                                                <p class="text-xs text-slate-400 mt-0.5">{{ Str::limit($cat->description, 55) }}</p>
                                            @endif
                                        </div>
                                        <span class="ml-2 inline-block h-3 w-3 rounded-full flex-shrink-0" style="background: {{ $cat->color }};"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $cat->posts_count }}</td>
                                <td class="px-5 py-4 text-slate-400">{{ $cat->sort_order }}</td>
                                <td class="px-5 py-4 text-right">
                                    {{-- Use data-* attributes so Blade escaping handles all special chars safely --}}
                                    <button type="button"
                                        data-id="{{ $cat->id }}"
                                        data-name="{{ $cat->name }}"
                                        data-description="{{ $cat->description ?? '' }}"
                                        data-color="{{ $cat->color }}"
                                        data-icon="{{ $cat->icon }}"
                                        data-sort="{{ $cat->sort_order }}"
                                        data-url="{{ route('admin.blog.categories.update', $cat) }}"
                                        onclick="openEditModal(this.dataset)"
                                        class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 hover:border-emerald-300 hover:text-emerald-700 transition mr-2">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.blog.categories.destroy', $cat) }}" class="inline"
                                        onsubmit="return confirm('Delete category? Posts will lose their category.')">
                                        @csrf @method('DELETE')
                                        <button class="rounded-full border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-100 transition">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- Create form --}}
        <div class="space-y-5">
            {{-- Validation errors for create form --}}
            @if ($errors->any() && !session('edit_category_id'))
                <div class="rounded-2xl border border-rose-300/40 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                    <p class="font-semibold mb-1">Please fix the following:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div class="glass-card p-6">
                <h2 class="text-lg font-semibold mb-5">Add New Category</h2>
                <form method="POST" action="{{ route('admin.blog.categories.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="form-label">Name <span class="text-rose-500">*</span></label>
                        <input class="form-input" type="text" name="name" required placeholder="e.g. Islamic Stories"
                            value="{{ old('name') }}">
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <input class="form-input" type="text" name="description" placeholder="Short description"
                            value="{{ old('description') }}">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="form-label">Icon (emoji)</label>
                            <input class="form-input" type="text" name="icon" maxlength="10" placeholder="📝"
                                value="{{ old('icon', '📝') }}">
                        </div>
                        <div>
                            <label class="form-label">Color</label>
                            <div class="flex gap-2">
                                <input class="form-input" type="text" name="color" id="new-color-text" placeholder="#059669"
                                    value="{{ old('color', '#059669') }}"
                                    oninput="document.getElementById('new-color-picker').value=this.value">
                                <input type="color" id="new-color-picker"
                                    value="{{ old('color', '#059669') }}"
                                    class="h-[46px] w-12 cursor-pointer rounded-lg border border-slate-200 bg-white p-1"
                                    oninput="document.getElementById('new-color-text').value=this.value">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Sort Order</label>
                        <input class="form-input" type="number" name="sort_order" min="0"
                            value="{{ old('sort_order', 0) }}">
                    </div>
                    <button type="submit" class="w-full rounded-full bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-emerald-800 transition">
                        Create Category
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Hidden data element to auto-reopen edit modal after a server-side validation failure --}}
@if (session('edit_category_id'))
    <div id="edit-reopen-data"
        data-id="{{ session('edit_category_id') }}"
        data-name="{{ old('name') }}"
        data-description="{{ old('description') }}"
        data-color="{{ old('color', '#059669') }}"
        data-icon="{{ old('icon', '📝') }}"
        data-sort="{{ old('sort_order', 0) }}"
        data-url="{{ route('admin.blog.categories.update', session('edit_category_id')) }}"
    ></div>
@endif

{{-- Validation errors for edit modal (shown above modal content) --}}
@if ($errors->any() && session('edit_category_id'))
    <div id="edit-modal-errors" class="hidden">
        <div class="mb-4 rounded-xl border border-rose-300/40 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    </div>
@endif

{{-- Edit modal --}}
<div id="edit-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40">
    <div class="glass-card w-full max-w-md p-7">
        <h2 class="text-lg font-semibold mb-5">Edit Category</h2>
        <div id="edit-modal-errors-target"></div>
        {{-- action is set by openEditModal() before this form can be shown --}}
        <form method="POST" id="edit-form" action="#" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Name <span class="text-rose-500">*</span></label>
                <input class="form-input" type="text" name="name" id="edit-name" required>
            </div>
            <div>
                <label class="form-label">Description</label>
                <input class="form-input" type="text" name="description" id="edit-desc">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label">Icon</label>
                    <input class="form-input" type="text" name="icon" id="edit-icon" maxlength="10">
                </div>
                <div>
                    <label class="form-label">Color</label>
                    <div class="flex gap-2">
                        <input class="form-input" type="text" name="color" id="edit-color-text" oninput="document.getElementById('edit-color-picker').value=this.value">
                        <input type="color" id="edit-color-picker" class="h-[46px] w-12 cursor-pointer rounded-lg border border-slate-200 bg-white p-1" oninput="document.getElementById('edit-color-text').value=this.value">
                    </div>
                </div>
            </div>
            <div>
                <label class="form-label">Sort Order</label>
                <input class="form-input" type="number" name="sort_order" id="edit-sort" min="0">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 rounded-full bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-emerald-800 transition">Save</button>
                <button type="button" onclick="closeEditModal()" class="flex-1 rounded-full border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(dataset) {
    const form = document.getElementById('edit-form');

    // Set the form action using the pre-built route URL from the data attribute
    form.action = dataset.url;

    document.getElementById('edit-name').value        = dataset.name;
    document.getElementById('edit-desc').value        = dataset.description;
    document.getElementById('edit-color-text').value  = dataset.color;
    document.getElementById('edit-color-picker').value = dataset.color;
    document.getElementById('edit-icon').value        = dataset.icon;
    document.getElementById('edit-sort').value        = dataset.sort;

    // Move any server-side validation errors into the modal
    const errorsSource = document.getElementById('edit-modal-errors');
    const errorsTarget = document.getElementById('edit-modal-errors-target');
    if (errorsSource && errorsTarget) {
        errorsTarget.innerHTML = errorsSource.innerHTML;
    }

    document.getElementById('edit-modal').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeEditModal() {
    document.getElementById('edit-modal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

// Guard: prevent accidental submission before a real category is loaded
document.getElementById('edit-form').addEventListener('submit', function (e) {
    if (!this.action || this.action === window.location.href || this.action.endsWith('#')) {
        e.preventDefault();
        alert('Something went wrong — please re-open the Edit modal and try again.');
    }
});

// Close on backdrop click
document.getElementById('edit-modal').addEventListener('click', function (e) {
    if (e.target === this) closeEditModal();
});

// Close on Escape key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeEditModal();
});

// Auto-reopen modal if server-side validation failed during an edit
document.addEventListener('DOMContentLoaded', function () {
    const reopenEl = document.getElementById('edit-reopen-data');
    if (reopenEl) openEditModal(reopenEl.dataset);
});
</script>
@endsection
