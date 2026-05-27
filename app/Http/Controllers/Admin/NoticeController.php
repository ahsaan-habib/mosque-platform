<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::query()->latest('publish_date')->get();

        return view('admin.notices.index', compact('notices'));
    }

    public function create()
    {
        return view('admin.notices.form', ['notice' => new Notice()]);
    }

    public function store(Request $request)
    {
        $notice = Notice::query()->create($this->validatedData($request));

        return redirect()->route('admin.notices.edit', $notice)->with('status', 'Notice created.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.notices.edit', $id);
    }

    public function edit(Notice $notice)
    {
        return view('admin.notices.form', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $notice->update($this->validatedData($request));

        return back()->with('status', 'Notice updated.');
    }

    public function destroy(Notice $notice)
    {
        if ($notice->attachment_path) {
            Storage::disk('public')->delete($notice->attachment_path);
        }

        $notice->delete();

        return redirect()->route('admin.notices.index')->with('status', 'Notice deleted.');
    }

    protected function validatedData(Request $request): array
    {
        $data = $request->validate([
            'title_fi' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'summary_fi' => ['required', 'string'],
            'summary_en' => ['nullable', 'string'],
            'content_fi' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'max:10240'],
            'remove_attachment' => ['nullable', 'boolean'],
            'publish_date' => ['required', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:publish_date'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $existingPath = $request->route('notice')?->attachment_path;
        $existingName = $request->route('notice')?->attachment_name;

        if ($request->boolean('remove_attachment') && $existingPath) {
            Storage::disk('public')->delete($existingPath);
            $existingPath = null;
            $existingName = null;
        }

        if ($request->hasFile('attachment')) {
            if ($existingPath) {
                Storage::disk('public')->delete($existingPath);
            }

            $file = $request->file('attachment');
            $data['attachment_path'] = $file->store('notice-attachments', 'public');
            $data['attachment_name'] = $file->getClientOriginalName();
        } else {
            $data['attachment_path'] = $existingPath;
            $data['attachment_name'] = $existingName;
        }

        $data['title'] = $data['title_fi'];
        $data['summary'] = $data['summary_fi'];
        $data['content'] = $data['content_fi'] ?? null;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
