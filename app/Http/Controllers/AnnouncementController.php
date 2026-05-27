<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Pagination\LengthAwarePaginator;
use Throwable;

class AnnouncementController extends Controller
{
    public function index()
    {
        try {
            $announcements = Announcement::query()->published()->latest('publish_date')->paginate(9);
        } catch (Throwable) {
            $announcements = new LengthAwarePaginator([], 0, 9);
        }

        return view('announcements.index', compact('announcements'));
    }
}
