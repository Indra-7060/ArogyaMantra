<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContentBlock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Editable website copy (content_blocks). Saved through the model so the content cache is cleared. */
class ContentController extends AdminController
{
    public const GROUP_LABELS = [
        'home' => 'Home page', 'about' => 'About', 'doctor' => 'Dr. Vrushali Maisekar', 'treatments' => 'Treatments', 'programs' => 'Programs',
        'skinergy' => 'Skinergy', 'hair-regain' => 'Hair Regain', 'contact' => 'Contact', 'shop' => 'Shop', 'legal' => 'Policies',
    ];

    public function index(Request $request)
    {
        $demoOnly = $request->query('image') === 'demo';
        $blocks = ContentBlock::query()
            ->when($request->query('pending') === '1', fn ($q) => $q->where('is_pending', true))
            ->when($demoOnly, fn ($q) => $q->where('type', 'image')->where('is_demo_image', true))
            ->orderBy('group')->orderBy('sort_order')->orderBy('id')
            ->get();
        $groups = $blocks->groupBy('group');

        return view('admin.content.index', [
            'groups' => $groups,
            'pendingOnly' => $request->query('pending') === '1',
            'pendingCount' => ContentBlock::where('is_pending', true)->count(),
            'demoOnly' => $demoOnly,
            'demoCount' => ContentBlock::where('type', 'image')->where('is_demo_image', true)->count(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'blocks' => ['required', 'array'],
            'blocks.*.value' => ['nullable', 'string', 'max:65000'],
            'blocks.*.is_demo_image' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $input = (array) $request->input('blocks', []);
        $changed = 0;
        DB::transaction(function () use ($request, $input, &$changed) {
            $blocks = ContentBlock::whereIn('id', array_keys($input))->get();
            foreach ($blocks as $block) {
                $row = (array) ($input[$block->id] ?? []);
                if ($block->type === 'image') {
                    if ($file = $request->file('images.'.$block->id)) {
                        $this->deleteUpload($block->value);
                        $block->value = $this->storeUpload($file, 'content');
                        $block->is_demo_image = false; // a staff upload is always a real photo
                    } elseif (array_key_exists('is_demo_image', $row)) {
                        $block->is_demo_image = (bool) $row['is_demo_image'];
                    }
                } elseif (array_key_exists('value', $row)) {
                    $block->value = $row['value'];
                }
                $block->is_pending = ! empty($row['is_pending']);
                if ($block->isDirty()) {
                    $block->save(); // model event clears the "content_blocks" cache
                    $changed++;
                }
            }
        });

        return back()->with('success', $changed ? "Website content saved ({$changed} ".str('block')->plural($changed).' updated).' : 'No changes to save.');
    }
}
