<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends AdminController
{
    public function index(Request $request)
    {
        $services = Service::query()
            ->when($request->filled('section'), fn ($q) => $q->where('section', $request->query('section')))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.trim($request->query('q')).'%'))
            ->when($request->query('needs_review') === '1', fn ($q) => $q->where('needs_review', true))
            ->when($request->query('published') === '0', fn ($q) => $q->where('is_published', false))
            ->when(array_key_exists((string) $request->query('image'), self::IMAGE_FILTERS), fn ($q) => $this->imageFilter($q, $request->query('image')))
            ->orderBy('sort_order')->orderBy('name')
            ->get();

        // Group in the order the sections are defined.
        $grouped = collect(Service::SECTIONS)
            ->map(fn ($label, $key) => ['label' => $label, 'items' => $services->where('section', $key)->values()])
            ->filter(fn ($g) => $g['items']->isNotEmpty());

        return view('admin.services.index', ['grouped' => $grouped, 'total' => $services->count()]);
    }

    public function create(Request $request)
    {
        return view('admin.services.form', ['service' => new Service([
            'section' => $request->query('section'), 'is_published' => true, 'needs_review' => true, 'sort_order' => 0,
        ])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $service = new Service($data);
        $service->slug = $this->uniqueSlug(Service::class, $data['slug'] ?? null, $data['name']);
        $service->image = $request->hasFile('image') ? $this->storeUpload($request->file('image'), 'services') : null;
        $service->is_demo_image = false;
        $this->flags($request, $service);
        $service->save();
        $this->clearSitemap();

        return redirect()->route('admin.services.edit', $service)->with('success', "\"{$service->name}\" created.");
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request, $service);
        $service->fill($data);
        $service->slug = $this->uniqueSlug(Service::class, $data['slug'] ?? null, $data['name'], $service->id);
        $removed = $request->boolean('remove_image') && ! $request->hasFile('image') && $service->image;
        $service->image = $this->replaceUpload($request->file('image'), $service->image, 'services', $request->boolean('remove_image'));
        $service->is_demo_image = $this->demoFlag($request, (bool) $service->is_demo_image, $request->hasFile('image'), (bool) $removed);
        $this->flags($request, $service);
        $service->save();
        $this->clearSitemap();

        return redirect()->route('admin.services.edit', $service)->with('success', "\"{$service->name}\" saved.");
    }

    public function destroy(Service $service)
    {
        $service->delete();
        $this->clearSitemap();

        return redirect()->route('admin.services.index')->with('success', "\"{$service->name}\" deleted.");
    }

    protected function flags(Request $request, Service $service): void
    {
        $service->is_published = $request->boolean('is_published');
        $service->needs_review = $request->boolean('needs_review');
    }

    protected function validated(Request $request, ?Service $service = null): array
    {
        $data = $request->validate([
            'section' => ['required', Rule::in(array_keys(Service::SECTIONS))],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [...self::SLUG_RULES, Rule::unique('services', 'slug')->ignore($service?->id)],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:60000'],
            'helpful_for' => ['nullable', 'string', 'max:5000'],
            'image' => self::IMAGE_RULES,
            'is_demo_image' => ['nullable', 'boolean'],
            'icon' => ['nullable', 'string', 'max:40', 'regex:/^[a-z0-9-]+$/'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ], [
            'slug.regex' => 'Slug may only contain lowercase letters, numbers and single dashes.',
            'icon.regex' => 'Use a Lucide icon name in lowercase with dashes, e.g. "leaf" or "flower-2".',
        ]);
        unset($data['image'], $data['is_demo_image']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if (isset($data['helpful_for'])) {
            $data['helpful_for'] = collect(preg_split('/\R/', $data['helpful_for']))->map(fn ($l) => trim($l))->filter()->implode("\n");
        }

        return $data;
    }
}
