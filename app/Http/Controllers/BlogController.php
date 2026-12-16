<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        return $this->listing($request, null);
    }

    public function category(Request $request, BlogCategory $category)
    {
        return $this->listing($request, $category);
    }

    protected function listing(Request $request, ?BlogCategory $category)
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $posts = BlogPost::published()->with('category')
            ->when($category, fn ($q) => $q->where('blog_category_id', $category->id))
            ->when($request->q, fn ($q, $term) => $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")->orWhere('excerpt', 'like', "%{$term}%")->orWhere('body', 'like', "%{$term}%")))
            ->latest('published_at')->paginate(9)->withQueryString();

        return view('blog.index', [
            'posts' => $posts,
            'category' => $category,
            'categories' => BlogCategory::withCount(['posts' => fn ($q) => $q->published()])->orderBy('sort_order')->get(),
        ]);
    }

    public function show(BlogPost $post)
    {
        abort_unless($post->status === 'published' && $post->published_at && $post->published_at->lte(now()), 404);
        $related = BlogPost::published()->whereKeyNot($post->id)
            ->orderByRaw('blog_category_id = ? desc', [$post->blog_category_id])->latest('published_at')->take(3)->get();

        return view('blog.show', compact('post', 'related'));
    }
}
