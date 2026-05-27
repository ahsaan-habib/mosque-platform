<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::query()->orderBy('starts_at')->get();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.form', ['event' => new Event()]);
    }

    public function store(Request $request)
    {
        $event = Event::query()->create($this->validatedData($request));

        return redirect()->route('admin.events.edit', $event)->with('status', 'Event created.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.events.edit', $id);
    }

    public function edit(Event $event)
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $event->update($this->validatedData($request));

        return back()->with('status', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        if ($event->attachment_path) {
            Storage::disk('public')->delete($event->attachment_path);
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Event deleted.');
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
            'location_fi' => ['nullable', 'string', 'max:255'],
            'location_en' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $existingPath = $request->route('event')?->attachment_path;
        $existingName = $request->route('event')?->attachment_name;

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
            $data['attachment_path'] = $file->store('event-attachments', 'public');
            $data['attachment_name'] = $file->getClientOriginalName();
        } else {
            $data['attachment_path'] = $existingPath;
            $data['attachment_name'] = $existingName;
        }

        $data['title'] = $data['title_fi'];
        $data['summary'] = $data['summary_fi'];
        $data['content'] = $data['content_fi'] ?? null;
        $data['location'] = $data['location_fi'] ?? null;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
