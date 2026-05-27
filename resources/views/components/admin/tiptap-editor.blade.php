@props([
    'name',
    'label' => 'Body Editor',
    'value' => '',
    'id' => null,
    'placeholder' => 'Write here...',
])

@php
    $fieldId = $id ?? str($name)->replace(['[', ']'], ['-', ''])->slug('-');
@endphp

<div {{ $attributes->merge(['class' => 'md:col-span-2']) }}>
    <label class="form-label" for="{{ $fieldId }}">{{ $label }}</label>
    <div
        class="tiptap-editor"
        data-tiptap-editor
        data-placeholder="{{ $placeholder }}"
        data-upload-url="{{ route('admin.editor-images.store') }}"
        data-csrf-token="{{ csrf_token() }}"
    >
        <div class="tiptap-toolbar" data-tiptap-toolbar>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="bold" aria-label="Bold">Bold</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="italic" aria-label="Italic">Italic</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="underline" aria-label="Underline">Underline</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="heading" data-tiptap-level="2" aria-label="Heading 2">H2</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="heading" data-tiptap-level="3" aria-label="Heading 3">H3</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="bulletList" aria-label="Bullet List">Bullet</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="orderedList" aria-label="Ordered List">Number</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="blockquote" aria-label="Blockquote">Quote</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="link" aria-label="Link">Link</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="image" aria-label="Upload Image">Image</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="undo" aria-label="Undo">Undo</button>
            <button type="button" class="tiptap-toolbar__button" data-tiptap-action="redo" aria-label="Redo">Redo</button>
        </div>

        <div class="tiptap-editor__content form-input" data-tiptap-content></div>
        <input type="file" class="hidden" accept="image/*" data-tiptap-image-input>

        <textarea
            class="form-input min-h-40 tiptap-editor__textarea"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            data-tiptap-input
        >{{ $value }}</textarea>
    </div>

    @error($name)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
