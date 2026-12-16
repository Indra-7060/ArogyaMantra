<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Shipment;
use App\Services\OrderService;
use App\Services\Payments\PaymentVerificationException;
use App\Services\Payments\RazorpayException;
use App\Services\Payments\RazorpayPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends AdminController
{
    public const PAYMENT_METHODS = [
        'cod' => 'Cash on Delivery', 'online' => 'Online payment', 'upi' => 'UPI', 'bank_transfer' => 'Bank transfer',
        'card' => 'Card', 'cash' => 'Cash at clinic',
    ];

    public const PAYMENT_ROW_STATUSES = ['pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded'];

    public function index(Request $request)
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $orders = Order::query()
            ->withCount('items')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.trim($request->query('q')).'%';
                $q->where(fn ($w) => $w->where('order_number', 'like', $term)->orWhere('customer_name', 'like', $term)
                    ->orWhere('email', 'like', $term)->orWhere('phone', 'like', $term));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->query('payment_status')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->latest()
            ->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'payments', 'shipments', 'refunds', 'user']);
        $paidTotal = (float) $order->payments->where('status', 'paid')->sum('amount');
        $refundedTotal = (float) $order->refunds->where('status', 'processed')->sum('amount');
        $pendingGatewayRefunds = (float) $order->refunds->where('status', 'pending')->sum('amount');
        $refundable = max(0, round((float) $order->grand_total - $refundedTotal - $pendingGatewayRefunds, 2));

        // Razorpay details (no credentials are passed to the view).
        $razorpay = app(RazorpayPaymentService::class);
        $razorpayPayments = $order->payments->filter(fn (Payment $p) => $p->isRazorpay());
        $razorpayRefundable = $razorpayPayments->where('status', 'paid')->filter(fn ($p) => $p->transaction_id)
            ->mapWithKeys(fn (Payment $p) => [$p->id => $razorpay->refundableOn($p)])->filter(fn ($v) => $v > 0);
        $razorpayReady = $razorpay->gateway()->isConfigured();
        $razorpayMode = $razorpay->gateway()->mode();

        return view('admin.orders.show', compact('order', 'paidTotal', 'refundedTotal', 'refundable', 'razorpayPayments',
            'razorpayRefundable', 'razorpayReady', 'razorpayMode'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        if ($data['status'] === 'cancelled' && $order->status !== 'cancelled') {
            throw ValidationException::withMessages(['status' => 'To cancel an order use the "Cancel order" form, which also restores stock.']);
        }
        if ($order->status === 'cancelled' && $data['status'] !== 'cancelled') {
            throw ValidationException::withMessages(['status' => 'A cancelled order cannot be reopened (its stock has already been restored). Ask the customer to place a new order.']);
        }

        $order->update($data);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order updated.');
    }

    public function cancel(Request $request, Order $order, OrderService $orders)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);
        $orders->cancel($order, $data['reason'], $request->user()->id);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order cancelled and stock restored.');
    }

    public function recordPayment(Request $request, Order $order)
    {
        $data = $request->validate([
            'method' => ['required', Rule::in(array_keys(self::PAYMENT_METHODS))],
            'transaction_id' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999'],
            'status' => ['required', Rule::in(array_keys(self::PAYMENT_ROW_STATUSES))],
            'paid_at' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($data, $order, $request) {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            $order->payments()->create([
                'method' => $data['method'],
                'transaction_id' => $data['transaction_id'] ?? null,
                'amount' => $data['amount'],
                'status' => $data['status'],
                'paid_at' => $data['status'] === 'paid' ? ($data['paid_at'] ?? now()) : ($data['paid_at'] ?? null),
                'recorded_by' => $request->user()->id,
            ]);
            $paid = (float) Payment::where('order_id', $order->id)->where('status', 'paid')->sum('amount');
            if ($data['status'] === 'paid' && $paid + 0.001 >= (float) $order->grand_total && ! in_array($order->payment_status, ['refunded', 'partially_refunded'], true)) {
                $order->update(['payment_status' => 'paid']);
            }
        });

        return redirect()->route('admin.orders.show', $order)->with('success', 'Payment recorded.');
    }

    public function saveShipment(Request $request, Order $order)
    {
        $data = $request->validate([
            'carrier' => ['nullable', 'string', 'max:255'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
            'tracking_url' => ['nullable', 'url:http,https', 'max:255'],
            'status' => ['required', Rule::in(array_keys(Shipment::STATUSES))],
            'shipped_at' => ['nullable', 'date'],
            'delivered_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        if ($order->status === 'cancelled') {
            throw ValidationException::withMessages(['status' => 'This order is cancelled — it cannot be shipped.']);
        }
        if (in_array($data['status'], ['shipped', 'in_transit', 'delivered'], true) && empty($data['shipped_at'])) {
            $data['shipped_at'] = now();
        }
        if ($data['status'] === 'delivered' && empty($data['delivered_at'])) {
            $data['delivered_at'] = now();
        }

        DB::transaction(function () use ($order, $data) {
            $shipment = $order->shipments()->first() ?? new Shipment(['order_id' => $order->id]);
            $shipment->fill($data);
            $shipment->order_id = $order->id;
            $shipment->save();

            if (in_array($data['status'], ['shipped', 'in_transit'], true) && in_array($order->status, ['pending', 'confirmed', 'processing'], true)) {
                $order->update(['status' => 'shipped']);
            } elseif ($data['status'] === 'delivered' && in_array($order->status, ['pending', 'confirmed', 'processing', 'shipped'], true)) {
                $order->update(['status' => 'delivered']);
            }
        });

        return redirect()->route('admin.orders.show', $order)->with('success', 'Shipment details saved.');
    }

    public function recordRefund(Request $request, Order $order)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(Refund::MANUAL_STATUSES))],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($order, $data, $request) {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            $processed = (float) Refund::where('order_id', $order->id)->where('status', 'processed')->sum('amount');
            $pending = (float) Refund::where('order_id', $order->id)->where('status', 'pending')->sum('amount');
            $available = round((float) $order->grand_total - $processed - $pending, 2);
            if ((float) $data['amount'] > $available + 0.001) {
                throw ValidationException::withMessages(['amount' => 'The refund cannot exceed '.money($available).' (order total minus refunds already processed or pending).']);
            }
            $order->refunds()->create($data + [
                'processed_at' => $data['status'] === 'processed' ? now() : null,
                'recorded_by' => $request->user()->id,
            ]);
            if ($data['status'] === 'processed') {
                $total = $processed + (float) $data['amount'];
                $order->update(['payment_status' => $total + 0.001 >= (float) $order->grand_total ? 'refunded' : 'partially_refunded']);
            }
        });

        return redirect()->route('admin.orders.show', $order)->with('success', 'Refund recorded.');
    }

    /** Asks Razorpay for the latest state of this order's payment (recovers lost callbacks / delayed webhooks). */
    public function syncRazorpay(Order $order, RazorpayPaymentService $razorpay)
    {
        if (! $razorpay->gateway()->isConfigured()) {
            return back()->with('error', 'Razorpay is not configured, so its records cannot be checked.');
        }
        try {
            $outcome = $razorpay->sync($order);
        } catch (RazorpayException|PaymentVerificationException $e) {
            return back()->with('error', 'Razorpay check failed: '.$e->getMessage());
        }

        return back()->with($outcome === 'paid' ? 'success' : 'info', match ($outcome) {
            'paid' => 'Razorpay confirms the payment was captured. The order is marked paid.',
            'processing' => 'Razorpay shows the payment authorised but not yet captured.',
            'failed' => 'Razorpay shows only failed payment attempts for this order.',
            default => 'Razorpay has no payment attempts for this order yet.',
        });
    }

    /** Refund a captured Razorpay payment through Razorpay's API. Status is tracked from Razorpay's answer and webhooks. */
    public function refundRazorpay(Request $request, Order $order, RazorpayPaymentService $razorpay)
    {
        $data = $request->validate([
            'payment_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);
        if (! $razorpay->gateway()->isConfigured()) {
            return back()->with('error', 'Razorpay is not configured, so refunds cannot be sent through it.');
        }
        $payment = $order->payments()->whereKey($data['payment_id'])->firstOrFail();

        $refund = $razorpay->refund($order, $payment, (float) $data['amount'], $data['reason'] ?? null, $request->user());

        return back()->with($refund->status === 'failed' ? 'error' : 'success', match ($refund->status) {
            'processed' => 'Refund of '.money($refund->amount).' processed by Razorpay ('.$refund->gateway_refund_id.').',
            'failed' => 'Razorpay did not accept the refund: '.$refund->failure_reason,
            default => 'Refund of '.money($refund->amount).' submitted to Razorpay and pending. Its status updates automatically (or use “Check status”).',
        });
    }

    public function refreshRefund(Order $order, Refund $refund, RazorpayPaymentService $razorpay)
    {
        abort_unless($refund->order_id === $order->id && $refund->gateway === 'razorpay', 404);
        if (! $razorpay->gateway()->isConfigured()) {
            return back()->with('error', 'Razorpay is not configured.');
        }
        try {
            $refund = $razorpay->refreshRefund($refund);
        } catch (RazorpayException $e) {
            return back()->with('error', 'Razorpay check failed: '.$e->getMessage());
        }

        return back()->with('info', 'Refund status from Razorpay: '.(Refund::STATUSES[$refund->status] ?? $refund->status).'.');
    }
}
