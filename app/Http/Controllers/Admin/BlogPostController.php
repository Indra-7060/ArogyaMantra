<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlogPostController extends AdminController
{
    public const STATUSES = ['draft' => 'Draft', 'published' => 'Published'];

    public function index(Request $request)
    {
        $posts = BlogPost::query()
            ->with('category')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.trim($request->query('q')).'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('category'), fn ($q) => $q->where('blog_category_id', $request->integer('category')))
            ->when($request->query('sample') === '1', fn ($q) => $q->where('is_sample', true))
            ->when(array_key_exists((string) $request->query('image'), self::IMAGE_FILTERS), fn ($q) => $this->imageFilter($q, $request->query('image'), 'featured_image'))
            ->orderByDesc('published_at')->latest('id')
            ->paginate(20)->withQueryString();

        return view('admin.blog.index', ['posts' => $posts, 'categories' => BlogCategory::orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.blog.form', [
            'post' => new BlogPost(['status' => 'draft', 'author_name' => 'Dr. Vrushali Maisekar']),
            'categories' => BlogCategory::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $post = new BlogPost($data);
        $post->slug = $this->uniqueSlug(BlogPost::class, $data['slug'] ?? null, $data['title']);
        $post->author_id = $request->user()->id;
        $post->is_sample = $request->boolean('is_sample');
        $post->featured_image = $request->hasFile('featured_image') ? $this->storeUpload($request->file('featured_image'), 'blog') : null;
        $post->is_demo_image = false;
        $this->applyPublishDate($post, $data);
        $post->save();
        $this->clearSitemap();

        return redirect()->route('admin.blog.edit', $post)->with('success', 'Post created.');
    }

    public function edit(BlogPost $post)
    {
        return view('admin.blog.form', ['post' => $post, 'categories' => BlogCategory::orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function update(Request $request, BlogPost $post)
    {
        $data = $this->validated($request, $post);
        $post->fill($data);
        $post->slug = $this->uniqueSlug(BlogPost::class, $data['slug'] ?? null, $data['title'], $post->id);
        $post->is_sample = $request->boolean('is_sample');
        $removed = $request->boolean('remove_image') && ! $request->hasFile('featured_image') && $post->featured_image;
        $post->featured_image = $this->replaceUpload($request->file('featured_image'), $post->featured_image, 'blog', $request->boolean('remove_image'));
        $post->is_demo_image = $this->demoFlag($request, (bool) $post->is_demo_image, $request->hasFile('featured_image'), (bool) $removed);
        $this->applyPublishDate($post, $data);
        $post->save();
        $this->clearSitemap();

        return redirect()->route('admin.blog.edit', $post)->with('success', 'Post saved.');
    }

    public function destroy(BlogPost $post)
    {
        $post->delete();
        $this->clearSitemap();

        return redirect()->route('admin.blog.index')->with('success', "\"{$post->title}\" deleted.");
    }

    protected function applyPublishDate(BlogPost $post, array $data): void
    {
        $post->published_at = $data['published_at'] ?? ($data['status'] === 'published' ? ($post->published_at ?? now()) : null);
    }

    protected function validated(Request $request, ?BlogPost $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [...self::SLUG_RULES, Rule::unique('blog_posts', 'slug')->ignore($post?->id)],
            'blog_category_id' => ['nullable', 'integer', 'exists:blog_categories,id'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:100000'],
            'featured_image' => self::IMAGE_RULES,
            'is_demo_image' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ], ['slug.regex' => 'Slug may only contain lowercase letters, numbers and single dashes.']);
        unset($data['featured_image'], $data['slug'], $data['is_demo_image']);

        return $data + ['slug' => $request->input('slug')];
    }
}
