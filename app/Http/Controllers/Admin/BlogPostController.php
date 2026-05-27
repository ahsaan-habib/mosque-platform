<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogPostController extends Controller
{
    // ── Admin create / edit post content ─────────────────────────────────────

    public function create()
    {
        $categories = BlogCategory::orderBy('sort_order')->orderBy('name')->get();
        return view('admin.blog.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePost($request);

        $post = BlogPost::create([
            'user_id'              => $request->user()->id,
            'blog_category_id'     => $data['blog_category_id'] ?? null,
            'title'                => $data['title'],
            'slug'                 => BlogPost::uniqueSlug($data['title']),
            'excerpt'              => $data['excerpt'] ?: BlogPost::autoExcerpt($data['content']),
            'content'              => $data['content'],
            'meta_description'     => $data['meta_description'] ?? null,
            'allow_comments'       => $data['allow_comments'] ?? true,
            'status'               => $data['action'] === 'publish' ? 'published' : 'draft',
            'reading_time_minutes' => BlogPost::calcReadingTime($data['content']),
            'published_at'         => $data['action'] === 'publish' ? now() : null,
            'featured_image_path'  => $this->handleImage($request),
        ]);

        $msg = $data['action'] === 'publish' ? 'Post published.' : 'Post saved as draft.';
        return redirect()->route('admin.blog.posts.show', $post)->with('status', $msg);
    }

    public function edit(BlogPost $post)
    {
        $categories = BlogCategory::orderBy('sort_order')->orderBy('name')->get();
        return view('admin.blog.posts.edit', compact('post', 'categories'));
    }

    public function updateContent(Request $request, BlogPost $post)
    {
        $data = $this->validatePost($request);

        $imageUpdate = [];
        if ($request->boolean('remove_image') && $post->featured_image_path) {
            Storage::delete($post->featured_image_path);
            $imageUpdate['featured_image_path'] = null;
        } elseif ($request->hasFile('featured_image')) {
            if ($post->featured_image_path) {
                Storage::delete($post->featured_image_path);
            }
            $imageUpdate['featured_image_path'] = $request->file('featured_image')->store('blog', 'public');
        }

        $status = $data['action'] === 'draft' ? 'draft' : 'published';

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
            'published_at'         => ($status === 'published' && ! $post->published_at)
                                        ? now()
                                        : $post->published_at,
        ] + $imageUpdate);

        return redirect()->route('admin.blog.posts.show', $post)->with('status', 'Post updated.');
    }

    // ── Status / moderation actions ───────────────────────────────────────────

    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');

        $posts = BlogPost::query()
            ->with(['user', 'category'])
            ->withCount(['comments' => fn($q) => $q->where('is_approved', true)])
            ->when($filter !== 'all', fn($q) => $q->where('status', $filter))
            ->when($request->get('q'), fn($q) => $q->where('title', 'like', '%'.$request->get('q').'%'))
            ->orderByDesc('updated_at')
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'all'       => BlogPost::count(),
            'pending'   => BlogPost::pending()->count(),
            'published' => BlogPost::published()->count(),
            'draft'     => BlogPost::where('status', 'draft')->count(),
            'rejected'  => BlogPost::where('status', 'rejected')->count(),
        ];

        $pendingComments = BlogComment::pending()->count();

        return view('admin.blog.posts.index', compact('posts', 'filter', 'counts', 'pendingComments'));
    }

    public function show(BlogPost $post)
    {
        $post->load(['user', 'category', 'comments.user']);
        return view('admin.blog.posts.show', compact('post'));
    }

    public function update(Request $request, BlogPost $post)
    {
        $data = $request->validate([
            'action'           => ['required', 'in:publish,reject,draft,feature,unfeature'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
            'is_featured'      => ['nullable', 'boolean'],
        ]);

        match ($data['action']) {
            'publish'   => $post->update(['status' => 'published', 'published_at' => $post->published_at ?? now(), 'rejection_reason' => null]),
            'reject'    => $post->update(['status' => 'rejected', 'rejection_reason' => $data['rejection_reason'] ?? null]),
            'draft'     => $post->update(['status' => 'draft']),
            'feature'   => $post->update(['is_featured' => true]),
            'unfeature' => $post->update(['is_featured' => false]),
        };

        return back()->with('status', 'Post updated.');
    }

    public function destroy(BlogPost $post)
    {
        if ($post->featured_image_path) {
            Storage::delete($post->featured_image_path);
        }
        $post->delete();
        return redirect()->route('admin.blog.posts.index')->with('status', 'Post deleted.');
    }

    // ── Private helpers ───────────────────────────────────────────────────────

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

    // Comment moderation
    public function approveComment(BlogComment $comment)
    {
        $comment->update(['is_approved' => true]);
        return back()->with('status', 'Comment approved.');
    }

    public function destroyComment(BlogComment $comment)
    {
        $comment->delete();
        return back()->with('status', 'Comment deleted.');
    }

    public function pendingComments()
    {
        $comments = BlogComment::pending()
            ->with(['post', 'user'])
            ->latest()
            ->paginate(20);

        return view('admin.blog.posts.comments', compact('comments'));
    }
}
