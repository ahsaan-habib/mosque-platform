<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Pagination\LengthAwarePaginator;
use Throwable;

class NoticeController extends Controller
{
    public function index()
    {
        try {
            $notices = Notice::query()->published()->latest('publish_date')->paginate(9);
        } catch (Throwable) {
            $notices = new LengthAwarePaginator([], 0, 9);
        }

        return view('notices.index', compact('notices'));
    }
}
