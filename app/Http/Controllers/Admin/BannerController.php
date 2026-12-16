<?php

namespace App\Http\Controllers\Admin;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BannerController extends AdminController
{
    public const PLACEMENTS = ['home-promo' => 'Homepage promotion', 'shop-top' => 'Shop page — top banner'];

    public function index(Request $request)
    {
        $banners = Banner::query()
            ->when(array_key_exists((string) $request->query('image'), self::IMAGE_FILTERS), fn ($q) => $this->imageFilter($q, $request->query('image')))
            ->orderBy('placement')->orderBy('sort_order')->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.form', ['banner' => new Banner(['placement' => 'home-promo', 'is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $banner = new Banner($this->validated($request));
        $banner->image = $request->hasFile('image') ? $this->storeUpload($request->file('image'), 'banners') : null;
        $banner->is_demo_image = false;
        $banner->is_active = $request->boolean('is_active');
        $banner->save();

        return redirect()->route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $banner->fill($this->validated($request));
        $removed = $request->boolean('remove_image') && ! $request->hasFile('image') && $banner->image;
        $banner->image = $this->replaceUpload($request->file('image'), $banner->image, 'banners', $request->boolean('remove_image'));
        $banner->is_demo_image = $this->demoFlag($request, (bool) $banner->is_demo_image, $request->hasFile('image'), (bool) $removed);
        $banner->is_active = $request->boolean('is_active');
        $banner->save();

        return redirect()->route('admin.banners.index')->with('success', 'Banner saved.');
    }

    public function destroy(Banner $banner)
    {
        $this->deleteUpload($banner->image);
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'placement' => ['required', Rule::in(array_keys(self::PLACEMENTS))],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'image' => self::IMAGE_RULES,
            'is_demo_image' => ['nullable', 'boolean'],
            'button_text' => ['nullable', 'string', 'max:255', 'required_with:button_link'],
            // Internal path ("/shop") or a full http(s) address only — never javascript: etc.
            'button_link' => ['nullable', 'string', 'max:255', 'regex:#^(/(?!/)|https?://)#i'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ], ['button_link.regex' => 'Use a website path starting with "/" (e.g. /shop) or a full address starting with https://.']);
        unset($data['image'], $data['is_demo_image']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
