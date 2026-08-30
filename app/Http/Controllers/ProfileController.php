<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        return view('profile.index', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'               => ['required', 'string', 'max:100'],
            'phone'              => ['nullable', 'string', 'max:30'],
            'bio'                => ['nullable', 'string', 'max:500'],
            'timezone'           => ['nullable', 'string', 'max:60'],
            'preferred_language' => ['nullable', 'string', 'max:10'],
            'avatar'             => ['nullable', 'image', 'max:2048'],
            'remove_avatar'      => ['nullable', 'boolean'],
        ]);

        // Handle avatar
        if ($request->boolean('remove_avatar') && $user->avatar_path) {
            Storage::delete($user->avatar_path);
            $data['avatar_path'] = null;
        } elseif ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::delete($user->avatar_path);
            }
            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        unset($data['avatar'], $data['remove_avatar']);

        $user->update($data);

        return back()->with('status', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'Password changed successfully.');
    }

    public function updateNotifications(Request $request)
    {
        $request->validate([
            'enabled'                  => ['nullable', 'boolean'],
            'advance_minutes'          => ['nullable', 'integer', \Illuminate\Validation\Rule::in((array) config('push.advance_choices'))],
            'prayers'                  => ['nullable', 'array'],
            'prayers.fajr'             => ['nullable', 'boolean'],
            'prayers.sunrise'          => ['nullable', 'boolean'],
            'prayers.dhuhr'            => ['nullable', 'boolean'],
            'prayers.asr'              => ['nullable', 'boolean'],
            'prayers.maghrib'          => ['nullable', 'boolean'],
            'prayers.isha'             => ['nullable', 'boolean'],
        ]);

        $prefs = [
            'enabled'         => $request->boolean('enabled'),
            'advance_minutes' => $this->advanceMinutes($request->input('advance_minutes')),
            'prayers'         => [
                'fajr'    => $request->boolean('prayers.fajr'),
                'sunrise' => $request->boolean('prayers.sunrise'),
                'dhuhr'   => $request->boolean('prayers.dhuhr'),
                'asr'     => $request->boolean('prayers.asr'),
                'maghrib' => $request->boolean('prayers.maghrib'),
                'isha'    => $request->boolean('prayers.isha'),
            ],
        ];

        $request->user()->update(['notification_preferences' => $prefs]);

        return response()->json(['ok' => true, 'prefs' => $prefs]);
    }

    /**
     * The advance choices live in config/push.php so this screen, the toast and
     * the dispatcher cannot disagree about what 15 or 30 minutes means.
     */
    protected function advanceMinutes(mixed $value): int
    {
        $choices = (array) config('push.advance_choices');
        $value   = is_numeric($value) ? (int) $value : null;

        return in_array($value, $choices, true)
            ? $value
            : (int) config('push.default_advance_minutes');
    }

    public function destroy(Request $request)
    {
        $request->validate(['password' => ['required', 'current_password']]);

        $user = $request->user();

        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($user->avatar_path) {
            Storage::delete($user->avatar_path);
        }

        $user->delete();

        return redirect()->route('home')->with('status', 'Your account has been deleted.');
    }
}
