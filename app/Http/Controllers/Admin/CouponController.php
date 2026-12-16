<?php

namespace App\Http\Controllers\Admin;

use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends AdminController
{
    public const TYPES = ['percent' => 'Percentage (%)', 'fixed' => 'Fixed amount (₹)'];

    public function index(Request $request)
    {
        $coupons = Coupon::query()
            ->when($request->filled('q'), fn ($q) => $q->where('code', 'like', '%'.strtoupper(trim($request->query('q'))).'%'))
            ->when($request->query('sample') === '1', fn ($q) => $q->where('is_sample', true))
            ->when($request->query('active') === '1', fn ($q) => $q->where('is_active', true))
            ->latest()
            ->paginate(20)->withQueryString();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.form', ['coupon' => new Coupon(['type' => 'percent', 'is_active' => true, 'min_subtotal' => 0])]);
    }

    public function store(Request $request)
    {
        $coupon = new Coupon($this->validated($request));
        $coupon->save();

        return redirect()->route('admin.coupons.index')->with('success', "Coupon {$coupon->code} created.");
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.form', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $coupon->update($this->validated($request, $coupon));

        return redirect()->route('admin.coupons.index')->with('success', "Coupon {$coupon->code} saved.");
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', "Coupon {$coupon->code} deleted. Past orders keep the code for reference.");
    }

    protected function validated(Request $request, ?Coupon $coupon = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'type' => ['required', Rule::in(array_keys(self::TYPES))],
            'value' => ['required', 'numeric', 'min:0.01', $request->input('type') === 'percent' ? 'max:100' : 'max:9999999'],
            'min_subtotal' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ], [
            'code.regex' => 'Use only letters, numbers, dashes and underscores (no spaces).',
            'value.max' => $request->input('type') === 'percent' ? 'A percentage discount cannot be more than 100%.' : 'The value is too large.',
        ]);

        $data['min_subtotal'] = $data['min_subtotal'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        $data['is_sample'] = $request->boolean('is_sample');

        return $data;
    }
}
