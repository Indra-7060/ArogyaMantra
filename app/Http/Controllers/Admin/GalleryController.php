<?php

namespace App\Http\Controllers\Admin;

use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryController extends AdminController
{
    public function index(Request $request)
    {
        $items = GalleryItem::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->query('category')))
            ->when($request->query('published') === '0', fn ($q) => $q->where('is_published', false))
            ->when(array_key_exists((string) $request->query('image'), self::IMAGE_FILTERS), fn ($q) => $this->imageFilter($q, $request->query('image')))
            ->orderBy('category')->orderBy('sort_order')->latest('id')
            ->paginate(24)->withQueryString();

        return view('admin.gallery.index', compact('items'));
    }

    public function create()
    {
        return view('admin.gallery.form', ['item' => new GalleryItem(['is_published' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $item = new GalleryItem($data);
        $item->image = $this->storeUpload($request->file('image'), 'gallery');
        $item->is_demo_image = false;
        $item->is_published = $request->boolean('is_published');
        $item->save();

        return redirect()->route('admin.gallery.index')->with('success', 'Image added to the gallery.');
    }

    public function edit(GalleryItem $item)
    {
        return view('admin.gallery.form', compact('item'));
    }

    public function update(Request $request, GalleryItem $item)
    {
        $data = $this->validated($request, false);
        $item->fill($data);
        if ($request->hasFile('image')) {
            $item->image = $this->replaceUpload($request->file('image'), $item->image, 'gallery');
        }
        $item->is_demo_image = $this->demoFlag($request, (bool) $item->is_demo_image, $request->hasFile('image'));
        $item->is_published = $request->boolean('is_published');
        $item->save();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item saved.');
    }

    public function destroy(GalleryItem $item)
    {
        $this->deleteUpload($item->image);
        $item->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item deleted.');
    }

    protected function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(GalleryItem::CATEGORIES))],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_demo_image' => ['nullable', 'boolean'],
        ]);
        unset($data['image'], $data['is_demo_image']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
