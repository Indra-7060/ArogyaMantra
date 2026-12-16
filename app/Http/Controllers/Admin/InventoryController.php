<?php

namespace App\Http\Controllers\Admin;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventoryController extends AdminController
{
    public const REASONS = [
        'restock' => 'Restock / new stock received',
        'manual_adjustment' => 'Manual correction (stock count)',
        'damaged' => 'Damaged / expired',
        'returned' => 'Customer return',
    ];

    public const ALL_REASONS = self::REASONS + [
        'order' => 'Order placed',
        'cancellation' => 'Order cancelled',
    ];

    public function index(Request $request)
    {
        $low = DashboardController::LOW_STOCK;

        $products = Product::query()
            ->with(['variants', 'category', 'images'])
            ->where('manage_stock', true)
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.trim($request->query('q')).'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('sku', 'like', $term)
                    ->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', $term)->orWhere('name', 'like', $term)));
            })
            ->when($request->query('stock') === 'low', fn ($q) => $q->where(fn ($w) => $w
                ->where(fn ($p) => $p->whereDoesntHave('variants')->where('stock_quantity', '<=', $low))
                ->orWhereHas('variants', fn ($v) => $v->where('stock_quantity', '<=', $low))))
            ->orderBy('name')
            ->paginate(25)->withQueryString();

        $movements = InventoryMovement::with(['product', 'variant', 'user'])
            ->when($request->filled('product'), fn ($q) => $q->where('product_id', $request->integer('product')))
            ->latest('id')
            ->paginate(25, ['*'], 'movements_page')->withQueryString();

        return view('admin.inventory.index', compact('products', 'movements', 'low'));
    }

    public function adjust(Request $request, OrderService $orders)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'variant_id' => ['nullable', 'integer', Rule::exists('product_variants', 'id')->where('product_id', $request->integer('product_id'))],
            'change' => ['required', 'integer', 'not_in:0', 'min:-1000000', 'max:1000000'],
            'reason' => ['required', Rule::in(array_keys(self::REASONS))],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'change.not_in' => 'Enter a quantity to add (e.g. 10) or remove (e.g. -3). Zero changes nothing.',
            'variant_id.exists' => 'That variant does not belong to the selected product.',
        ]);

        $balance = DB::transaction(function () use ($data, $orders) {
            $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();
            $variant = ! empty($data['variant_id']) ? ProductVariant::whereKey($data['variant_id'])->lockForUpdate()->firstOrFail() : null;
            if (! $variant && $product->variants()->exists()) {
                throw ValidationException::withMessages(['variant_id' => "\"{$product->name}\" has variants — adjust the stock of a specific variant."]);
            }
            $current = (int) ($variant ?? $product)->stock_quantity;
            if ($current + (int) $data['change'] < 0) {
                throw ValidationException::withMessages(['change' => "Stock cannot go below zero (current stock: {$current})."]);
            }
            $orders->adjustStock($product, $variant, (int) $data['change'], $data['reason'], $data['note'] ?? null);

            return [$product->name.($variant ? ' — '.$variant->name : ''), $current + (int) $data['change']];
        });

        return back()->with('success', "Stock updated for {$balance[0]}. New balance: {$balance[1]}.");
    }
}
