<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->get('q');
        $categoryId = $request->get('category');

        $posts = BlogPost::query()
            ->published()
            ->with(['user', 'category'])
            ->withCount(['comments' => fn($q) => $q->where('is_approved', true)])
            ->when($search, fn($q) => $q->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            }))
            ->when($categoryId, fn($q) => $q->where('blog_category_id', $categoryId))
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = BlogCategory::withPostCounts()->get();
        $featured   = BlogPost::query()->published()->featured()->with('user', 'category')->latest('published_at')->first();

        return view('blog.index', compact('posts', 'categories', 'search', 'categoryId', 'featured'));
    }

    public function show(BlogPost $post)
    {
        if ($post->status !== 'published') {
            abort(404);
        }

        $post->load(['user', 'category', 'approvedComments.user', 'approvedComments.replies.user']);

        $related = BlogPost::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->when($post->blog_category_id, fn($q) => $q->where('blog_category_id', $post->blog_category_id))
            ->with('user', 'category')
            ->latest('published_at')
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $more = BlogPost::query()
                ->published()
                ->where('id', '!=', $post->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->with('user', 'category')
                ->latest('published_at')
                ->take(3 - $related->count())
                ->get();
            $related = $related->concat($more);
        }

        return view('blog.show', compact('post', 'related'));
    }

    public function category(BlogCategory $category)
    {
        $posts = BlogPost::query()
            ->published()
            ->where('blog_category_id', $category->id)
            ->with(['user', 'category'])
            ->withCount(['comments' => fn($q) => $q->where('is_approved', true)])
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('blog.category', compact('category', 'posts'));
    }

    public function storeComment(Request $request, BlogPost $post)
    {
        if ($post->status !== 'published' || ! $post->allow_comments) {
            abort(403);
        }

        $key = 'blog-comment:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['comment' => 'Too many comments. Please wait a while.'])->withInput();
        }
        RateLimiter::hit($key, 600);

        $data = $request->validate([
            'author_name'  => ['required', 'string', 'max:80'],
            'author_email' => ['nullable', 'email', 'max:255'],
            'content'      => ['required', 'string', 'min:3', 'max:1000'],
            'parent_id'    => ['nullable', 'exists:blog_comments,id'],
        ]);

        // If logged in user, override name/email
        if ($user = $request->user()) {
            $data['author_name']  = $user->name;
            $data['author_email'] = $user->email;
            $data['user_id']      = $user->id;
            $data['is_approved']  = true; // auto-approve logged-in users
        } else {
            $data['is_approved'] = false;
        }

        $post->comments()->create($data + ['blog_post_id' => $post->id]);

        $msg = $request->user()
            ? 'Your comment has been posted.'
            : 'Your comment is awaiting moderation. Thank you!';

        return back()->with('comment_status', $msg);
    }
}
