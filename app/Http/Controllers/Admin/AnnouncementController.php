<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::query()->latest('publish_date')->get();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.form', ['announcement' => new Announcement()]);
    }

    public function store(Request $request)
    {
        $announcement = Announcement::query()->create($this->validatedData($request));

        return redirect()->route('admin.announcements.edit', $announcement)->with('status', 'Announcement created.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.announcements.edit', $id);
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $announcement->update($this->validatedData($request));

        return back()->with('status', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->attachment_path) {
            Storage::disk('public')->delete($announcement->attachment_path);
        }

        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', 'Announcement deleted.');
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
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $existingPath = $request->route('announcement')?->attachment_path;
        $existingName = $request->route('announcement')?->attachment_name;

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
            $data['attachment_path'] = $file->store('announcement-attachments', 'public');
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
