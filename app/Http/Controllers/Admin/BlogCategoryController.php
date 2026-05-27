<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::withCount('posts')->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.blog.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
            'color'       => ['nullable', 'string', 'max:20'],
            'icon'        => ['nullable', 'string', 'max:10'],
            'sort_order'  => ['nullable', 'integer'],
        ]);

        BlogCategory::create(array_merge($data, [
            'slug' => BlogCategory::uniqueSlug($data['name']),
        ]));

        return redirect()->route('admin.blog.categories.index')->with('status', 'Category created.');
    }

    public function update(Request $request, BlogCategory $category)
    {
        $validator = Validator::make($request->all(), [
            'name'        => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
            'color'       => ['nullable', 'string', 'max:20'],
            'icon'        => ['nullable', 'string', 'max:10'],
            'sort_order'  => ['nullable', 'integer'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('edit_category_id', $category->id);
        }

        $data = $validator->validated();

        $category->update(array_merge($data, [
            'slug' => BlogCategory::uniqueSlug($data['name'], $category->id),
        ]));

        return redirect()->route('admin.blog.categories.index')->with('status', 'Category updated.');
    }

    public function destroy(BlogCategory $category)
    {
        $category->delete();
        return redirect()->route('admin.blog.categories.index')->with('status', 'Category deleted.');
    }
}
