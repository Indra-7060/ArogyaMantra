<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Website settings (settings table). Saved through the model so the settings cache is cleared. */
class SettingController extends AdminController
{
    public const GROUP_LABELS = ['general' => 'General', 'contact' => 'Contact & location', 'social' => 'Social media', 'shop' => 'Shop', 'seo' => 'SEO'];

    public function index(Request $request)
    {
        $settings = Setting::query()
            ->when($request->query('pending') === '1', fn ($q) => $q->where('is_pending', true))
            ->orderBy('id')->get();
        $order = array_keys(self::GROUP_LABELS);
        $groups = $settings->groupBy('group')->sortBy(fn ($rows, $group) => ($i = array_search($group, $order, true)) === false ? 99 : $i);

        return view('admin.settings.index', [
            'groups' => $groups,
            'pendingOnly' => $request->query('pending') === '1',
            'pendingCount' => Setting::where('is_pending', true)->count(),
        ]);
    }

    public function update(Request $request)
    {
        $input = (array) $request->input('settings', []);
        $settings = Setting::whereIn('id', array_keys($input))->get();

        $rules = ['settings' => ['required', 'array']];
        $attributes = [];
        foreach ($settings as $setting) {
            $field = "settings.{$setting->id}.value";
            $rules[$field] = match ($setting->type) {
                'email' => ['nullable', 'email', 'max:255'],
                'url' => ['nullable', 'url:http,https', 'max:1000'],
                'number' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
                'boolean' => ['nullable', 'in:0,1'],
                'textarea' => ['nullable', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:1000'],
            };
            $attributes[$field] = '"'.$setting->label.'"';
        }
        $request->validate($rules, [], $attributes);

        $changed = 0;
        DB::transaction(function () use ($settings, $input, &$changed) {
            foreach ($settings as $setting) {
                $row = (array) ($input[$setting->id] ?? []);
                $value = $row['value'] ?? null;
                if ($setting->type === 'boolean') {
                    $value = ! empty($value) ? '1' : '0';
                }
                $setting->value = is_string($value) ? trim($value) : $value;
                $setting->is_pending = ! empty($row['is_pending']);
                if ($setting->isDirty()) {
                    $setting->save(); // model event clears the "settings" cache
                    $changed++;
                }
            }
        });

        return back()->with('success', $changed ? "Settings saved ({$changed} changed)." : 'No changes to save.');
    }
}
