<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserBlogController extends Controller
{
    public function index(Request $request)
    {
        $posts = BlogPost::query()
            ->forUser($request->user()->id)
            ->with('category')
            ->withCount(['comments' => fn($q) => $q->where('is_approved', true)])
            ->orderByDesc('updated_at')
            ->paginate(12);

        $counts = [
            'all'       => BlogPost::forUser($request->user()->id)->count(),
            'draft'     => BlogPost::forUser($request->user()->id)->where('status', 'draft')->count(),
            'pending'   => BlogPost::forUser($request->user()->id)->where('status', 'pending')->count(),
            'published' => BlogPost::forUser($request->user()->id)->where('status', 'published')->count(),
            'rejected'  => BlogPost::forUser($request->user()->id)->where('status', 'rejected')->count(),
        ];

        return view('my-blog.index', compact('posts', 'counts'));
    }

    public function create()
    {
        $categories = BlogCategory::orderBy('sort_order')->orderBy('name')->get();
        return view('my-blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePost($request);
        $user = $request->user();

        $status = $data['action'] === 'publish' ? 'pending' : 'draft';
        // Admin users publish directly
        if ($user->is_admin && $data['action'] === 'publish') {
            $status = 'published';
        }

        $post = BlogPost::create([
            'user_id'          => $user->id,
            'blog_category_id' => $data['blog_category_id'] ?? null,
            'title'            => $data['title'],
            'slug'             => BlogPost::uniqueSlug($data['title']),
            'excerpt'          => $data['excerpt'] ?: BlogPost::autoExcerpt($data['content']),
            'content'          => $data['content'],
            'meta_description' => $data['meta_description'] ?? null,
            'allow_comments'   => $data['allow_comments'] ?? true,
            'status'           => $status,
            'reading_time_minutes' => BlogPost::calcReadingTime($data['content']),
            'published_at'     => $status === 'published' ? now() : null,
            'featured_image_path' => $this->handleImage($request),
        ]);

        $msg = match ($status) {
            'published' => 'Post published successfully!',
            'pending'   => 'Post submitted for review. It will be published after approval.',
            default     => 'Post saved as draft.',
        };

        return redirect()->route('my-blog.index')->with('status', $msg);
    }

    public function edit(Request $request, BlogPost $post)
    {
        $this->authorizePost($request, $post);
        $categories = BlogCategory::orderBy('sort_order')->orderBy('name')->get();
        return view('my-blog.edit', compact('post', 'categories'));
    }

    public function update(Request $request, BlogPost $post)
    {
        $this->authorizePost($request, $post);

        // Can't edit a published post without going back to pending
        if ($post->status === 'rejected') {
            $post->rejection_reason = null;
        }

        $data = $this->validatePost($request);
        $user = $request->user();

        $status = match (true) {
            $data['action'] === 'draft'   => 'draft',
            $user->is_admin               => 'published',
            default                       => 'pending',
        };

        $imageUpdate = [];
        if ($request->boolean('remove_image') && $post->featured_image_path) {
            Storage::delete($post->featured_image_path);
            $imageUpdate['featured_image_path'] = null;
        } elseif ($request->hasFile('featured_image')) {
            if ($post->featured_image_path) Storage::delete($post->featured_image_path);
            $imageUpdate['featured_image_path'] = $request->file('featured_image')->store('blog', 'public');
        }

        $post->update([
            'blog_category_id'     => $data['blog_category_id'] ?? null,
            'title'                => $data['title'],
            'slug'                 => BlogPost::uniqueSlug($data['title'], $post->id),
            'excerpt'              => $data['excerpt'] ?: BlogPost::autoExcerpt($data['content']),
            'content'              => $data['content'],
            'meta_description'     => $data['meta_description'] ?? null,
            'allow_comments'       => $data['allow_comments'] ?? true,
            'status'               => $status,
            'reading_time_minutes' => BlogPost::calcReadingTime($data['content']),
            'published_at'         => ($status === 'published' && ! $post->published_at) ? now() : $post->published_at,
        ] + $imageUpdate);

        return redirect()->route('my-blog.index')->with('status', 'Post updated successfully.');
    }

    public function destroy(Request $request, BlogPost $post)
    {
        $this->authorizePost($request, $post);

        if ($post->featured_image_path) {
            Storage::delete($post->featured_image_path);
        }

        $post->delete();

        return redirect()->route('my-blog.index')->with('status', 'Post deleted.');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title'            => ['required', 'string', 'max:200'],
            'blog_category_id' => ['nullable', 'exists:blog_categories,id'],
            'excerpt'          => ['nullable', 'string', 'max:500'],
            'content'          => ['required', 'string', 'min:30'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'allow_comments'   => ['nullable', 'boolean'],
            'featured_image'   => ['nullable', 'image', 'max:3072'],
            'action'           => ['required', 'in:draft,publish'],
        ]);
    }

    private function handleImage(Request $request): ?string
    {
        if ($request->hasFile('featured_image')) {
            return $request->file('featured_image')->store('blog', 'public');
        }
        return null;
    }

    private function authorizePost(Request $request, BlogPost $post): void
    {
        $user = $request->user();
        if ($post->user_id !== $user->id && ! $user->is_admin) {
            abort(403);
        }
    }
}
