<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends AdminController
{
    public function index(Request $request)
    {
        $customers = User::query()
            ->where('role', 'customer')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'grand_total')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.trim($request->query('q')).'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('phone', 'like', $term));
            })
            ->when($request->query('active') === '1', fn ($q) => $q->where('is_active', true))
            ->when($request->query('active') === '0', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(20)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        abort_unless($customer->role === 'customer', 404);
        $orders = $customer->orders()->withCount('items')->latest()->paginate(15);
        $totalSpent = (float) $customer->orders()->where('status', '!=', 'cancelled')->sum('grand_total');

        return view('admin.customers.show', compact('customer', 'orders', 'totalSpent'));
    }

    /** Only the active flag can be changed by staff; profile data belongs to the customer. */
    public function update(Request $request, User $customer)
    {
        abort_unless($customer->role === 'customer', 404);
        $request->validate(['is_active' => ['nullable', 'boolean']]);
        $customer->forceFill(['is_active' => $request->boolean('is_active')])->save();

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', $customer->is_active ? 'Customer account enabled.' : 'Customer account disabled — they can no longer sign in.');
    }
}
