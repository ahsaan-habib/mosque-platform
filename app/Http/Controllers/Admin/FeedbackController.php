<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');

        $feedbacks = Feedback::query()
            ->when($filter === 'unreviewed', fn ($q) => $q->unreviewed())
            ->when($filter === 'reviewed', fn ($q) => $q->reviewed())
            ->when($request->get('category'), fn ($q) => $q->where('category', $request->get('category')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'all'        => Feedback::count(),
            'unreviewed' => Feedback::unreviewed()->count(),
            'reviewed'   => Feedback::reviewed()->count(),
        ];

        $avgRating = round(Feedback::whereNotNull('rating')->avg('rating'), 1);

        return view('admin.feedback.index', compact('feedbacks', 'filter', 'counts', 'avgRating'));
    }

    public function show(Feedback $feedback)
    {
        return view('admin.feedback.show', compact('feedback'));
    }

    public function update(Request $request, Feedback $feedback)
    {
        $data = $request->validate([
            'is_reviewed' => ['required', 'boolean'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $feedback->update($data);

        return back()->with('status', 'Feedback updated.');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return redirect()->route('admin.feedback.index')->with('status', 'Feedback deleted.');
    }
}
