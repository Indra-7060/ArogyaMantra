<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FaqController extends AdminController
{
    public function index(Request $request)
    {
        $faqs = Faq::query()
            ->when($request->filled('section'), fn ($q) => $q->where('section', $request->query('section')))
            ->when($request->filled('q'), fn ($q) => $q->where('question', 'like', '%'.trim($request->query('q')).'%'))
            ->when($request->query('sample') === '1', fn ($q) => $q->where('is_sample', true))
            ->orderBy('section')->orderBy('sort_order')
            ->paginate(30)->withQueryString();

        return view('admin.faqs.index', compact('faqs') + ['sections' => Faq::sections()]);
    }

    public function create(Request $request)
    {
        return view('admin.faqs.form', ['faq' => new Faq(['section' => $request->query('section', 'general'), 'is_published' => true, 'sort_order' => 0]), 'sections' => Faq::sections()]);
    }

    public function store(Request $request)
    {
        Faq::create($this->validated($request));

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ added.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.form', compact('faq') + ['sections' => Faq::sections()]);
    }

    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->validated($request));

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ saved.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'section' => ['required', Rule::in(array_keys(Faq::sections()))],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_sample'] = $request->boolean('is_sample');

        return $data;
    }
}
