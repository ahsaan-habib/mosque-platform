<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'timezone' => ['nullable', 'string', 'max:60'],
        ]);

        $user = User::query()->create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => $data['password'],
            'is_admin'  => false,
            'is_member' => true,
            'timezone'  => $data['timezone'] ?? 'UTC',
            'notification_preferences' => User::defaultNotificationPreferences(),
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('profile.index')->with('status', 'Welcome! Your account has been created.');
    }
}
