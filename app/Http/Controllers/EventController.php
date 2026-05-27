<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Pagination\LengthAwarePaginator;
use Throwable;

class EventController extends Controller
{
    public function index()
    {
        try {
            $events = Event::query()->upcoming()->paginate(9);
        } catch (Throwable) {
            $events = new LengthAwarePaginator([], 0, 9);
        }

        return view('events.index', compact('events'));
    }
}
