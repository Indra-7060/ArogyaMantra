<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlogCategoryController extends AdminController
{
    public function index()
    {
        return view('admin.blog.categories', [
            'categories' => BlogCategory::withCount('posts')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $category = new BlogCategory($data);
        $category->slug = $this->uniqueSlug(BlogCategory::class, $data['slug'] ?? null, $data['name']);
        $category->save();
        $this->clearSitemap();

        return redirect()->route('admin.blog-categories.index')->with('success', "Category \"{$category->name}\" added.");
    }

    public function update(Request $request, BlogCategory $blogCategory)
    {
        $data = $this->validated($request, $blogCategory);
        $blogCategory->fill($data);
        $blogCategory->slug = $this->uniqueSlug(BlogCategory::class, $data['slug'] ?? null, $data['name'], $blogCategory->id);
        $blogCategory->save();
        $this->clearSitemap();

        return redirect()->route('admin.blog-categories.index')->with('success', "Category \"{$blogCategory->name}\" saved.");
    }

    public function destroy(BlogCategory $blogCategory)
    {
        $blogCategory->delete(); // posts keep existing, without a category (FK nullOnDelete)
        $this->clearSitemap();

        return redirect()->route('admin.blog-categories.index')->with('success', "Category \"{$blogCategory->name}\" deleted. Its posts are now uncategorised.");
    }

    protected function validated(Request $request, ?BlogCategory $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [...self::SLUG_RULES, Rule::unique('blog_categories', 'slug')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ], ['slug.regex' => 'Slug may only contain lowercase letters, numbers and single dashes.']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
