<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Save a Web Push subscription endpoint.
     * Called from the frontend after the user grants permission.
     */
    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'endpoint'        => ['required', 'string', 'max:500'],
            'p256dh_key'      => ['nullable', 'string', 'max:255'],
            'auth_token'      => ['nullable', 'string', 'max:100'],
            'prayer_filters'  => ['nullable', 'array'],
            'advance_minutes' => ['nullable', 'integer', 'in:0,5,10,15,20,30'],
        ]);

        $sub = PushSubscription::query()->updateOrCreate(
            ['endpoint' => $data['endpoint']],
            [
                'user_id'         => $request->user()?->id,
                'p256dh_key'      => $data['p256dh_key'] ?? null,
                'auth_token'      => $data['auth_token'] ?? null,
                'prayer_filters'  => $data['prayer_filters'] ?? null,
                'advance_minutes' => $data['advance_minutes'] ?? 10,
            ]
        );

        return response()->json(['ok' => true, 'id' => $sub->id]);
    }

    /**
     * Remove a push subscription (user unsubscribes).
     */
    public function unsubscribe(Request $request)
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string'],
        ]);

        PushSubscription::query()->where('endpoint', $data['endpoint'])->delete();

        return response()->json(['ok' => true]);
    }

    /**
     * Update prayer filters for an existing subscription.
     */
    public function updateFilters(Request $request)
    {
        $data = $request->validate([
            'endpoint'        => ['required', 'string'],
            'prayer_filters'  => ['required', 'array'],
            'advance_minutes' => ['nullable', 'integer', 'in:0,5,10,15,20,30'],
        ]);

        PushSubscription::query()
            ->where('endpoint', $data['endpoint'])
            ->update([
                'prayer_filters'  => $data['prayer_filters'],
                'advance_minutes' => $data['advance_minutes'] ?? 10,
            ]);

        return response()->json(['ok' => true]);
    }
}
