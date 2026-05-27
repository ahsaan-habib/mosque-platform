<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\Event;
use App\Models\Feedback;
use App\Models\GalleryPhoto;
use App\Models\Notice;
use App\Models\Page;
use App\Models\PrayerTiming;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $unreviewedFeedback = Feedback::unreviewed()->count();
        $pendingBlogPosts   = BlogPost::pending()->count();
        $pendingComments    = BlogComment::pending()->count();
        $avgRating          = round(Feedback::whereNotNull('rating')->avg('rating'), 1);

        return view('admin.dashboard', [
            'stats' => [
                'Pages'          => Page::count(),
                'Notices'        => Notice::count(),
                'Announcements'  => Announcement::count(),
                'Events'         => Event::count(),
                'Gallery Photos' => GalleryPhoto::count(),
                'Prayer Timings' => PrayerTiming::count(),
                'Members'        => User::where('is_member', true)->count(),
                'Blog Posts'     => BlogPost::published()->count(),
                'Pending Posts'  => $pendingBlogPosts,
                'Feedback (New)' => $unreviewedFeedback,
            ],
            'avgRating'          => $avgRating,
            'unreviewedFeedback' => $unreviewedFeedback,
            'pendingBlogPosts'   => $pendingBlogPosts,
            'pendingComments'    => $pendingComments,
        ]);
    }
}
