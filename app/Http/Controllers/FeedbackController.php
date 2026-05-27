<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class FeedbackController extends Controller
{
    public function create()
    {
        return view('feedback.create');
    }

    public function store(Request $request)
    {
        // Rate-limit: 3 submissions per IP per hour
        $key = 'feedback:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'message' => "You've sent too many messages. Please wait {$seconds} seconds before trying again.",
            ])->withInput();
        }

        RateLimiter::hit($key, 3600);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['nullable', 'email', 'max:255'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'rating'   => ['nullable', 'integer', 'min:1', 'max:5'],
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(Feedback::$categories))],
            'message'  => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Feedback::query()->create(array_merge($data, [
            'locale'     => app()->getLocale(),
            'ip_address' => $request->ip(),
        ]));

        return redirect()->route('feedback.thanks');
    }

    public function thanks()
    {
        return view('feedback.thanks');
    }
}
