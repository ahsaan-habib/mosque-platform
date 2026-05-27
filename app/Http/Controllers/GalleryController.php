<?php

namespace App\Http\Controllers;

use App\Models\GalleryPhoto;
use Illuminate\Pagination\LengthAwarePaginator;
use Throwable;

class GalleryController extends Controller
{
    public function index()
    {
        try {
            $photos = GalleryPhoto::query()->visible()->paginate(12);
        } catch (Throwable) {
            $photos = new LengthAwarePaginator([], 0, 12);
        }

        return view('gallery.index', compact('photos'));
    }
}
