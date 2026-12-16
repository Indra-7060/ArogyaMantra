@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('subtitle')
    Welcome back, {{ auth()->user()->name }}. Here is what needs attention today, {{ now()->format('l, j F Y') }}.
@endsection

@php
    $sectionHeading = 'font-sans text-xs font-semibold tracking-[0.16em] text-ink-muted uppercase';
    $demoTotal = $demoImages->sum('count');
@endphp

@section('content')
    @if ($kpis)
        <section aria-labelledby="dash-overview">
        <h2 id="dash-overview" class="{{ $sectionHeading }} mb-3">At a glance</h2>
        {{-- Two per row on phones (icon above the label) so the numbers fit on one screen; side-by-side icon from 640px. --}}
        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            @foreach ($kpis as $kpi)
                @php $isAlert = ! empty($kpi['alert']) && (int) $kpi['value'] > 0; @endphp
                <{{ $kpi['url'] ? 'a' : 'div' }} @if ($kpi['url']) href="{{ $kpi['url'] }}" @endif
                    @class(['card flex h-full flex-col items-start gap-3 p-4 transition sm:min-h-[7.5rem] sm:flex-row sm:gap-4 sm:p-5', 'hover:-translate-y-0.5 hover:shadow-lift' => $kpi['url'], 'ring-1 ring-burgundy-200' => $isAlert])>
                    <span @class(['flex h-9 w-9 shrink-0 items-center justify-center rounded-xl sm:h-11 sm:w-11', 'bg-burgundy-50 text-burgundy-600' => $isAlert, 'bg-cream text-gold-600' => ! $isAlert])>
                        <i data-lucide="{{ $kpi['icon'] }}" class="h-5 w-5"></i>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm text-ink-muted">{{ $kpi['label'] }}</span>
                        <span class="mt-0.5 block font-serif text-2xl leading-tight font-semibold break-words text-ink sm:text-3xl">{{ $kpi['value'] }}</span>
                        @if (! empty($kpi['hint']))<span class="block text-xs text-ink-muted">{{ $kpi['hint'] }}</span>@endif
                    </span>
                </{{ $kpi['url'] ? 'a' : 'div' }}>
            @endforeach
        </div>
        </section>
    @endif

    <div @class(['grid grid-cols-1 gap-6 xl:grid-cols-3', 'mt-10' => $kpis])>
        <div class="min-w-0 space-y-6 xl:col-span-2">
            @if (auth()->user()->canAccess('orders') || auth()->user()->canAccess('enquiries'))
                <h2 class="{{ $sectionHeading }} mb-3">Recent activity</h2>
            @endif
            @if (auth()->user()->canAccess('orders'))
                <section class="card overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-beige/70 px-5 py-4">
                        <h3 class="text-2xl">Recent orders</h3>
                        <a href="{{ route('admin.orders.index') }}" class="link-arrow text-sm">All orders <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="admin-table">
                            <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Payment</th><th class="text-right">Total</th></tr></thead>
                            <tbody class="divide-y divide-beige/60">
                                @forelse ($recentOrders as $order)
                                    <tr>
                                        <td><a href="{{ route('admin.orders.show', $order) }}" class="font-medium whitespace-nowrap text-burgundy-700 hover:underline">{{ $order->order_number }}</a>
                                            <span class="block text-xs text-ink-muted">{{ $order->created_at->format('d M, h:i a') }} · {{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}</span></td>
                                        <td>{{ $order->customer_name }}</td>
                                        <td>@include('admin.partials.badge', ['status' => $order->status, 'label' => $order->status_label])</td>
                                        <td>@include('admin.partials.badge', ['status' => $order->payment_status, 'label' => $order->payment_status_label])</td>
                                        <td class="text-right font-medium whitespace-nowrap">{{ money($order->grand_total) }}</td>
                                    </tr>
                                @empty
                                    @include('admin.partials.empty', ['colspan' => 5, 'icon' => 'shopping-cart', 'title' => 'No orders yet', 'text' => 'New shop orders will appear here.'])
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            @if (auth()->user()->canAccess('enquiries'))
                <section class="card overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-beige/70 px-5 py-4">
                        <h3 class="text-2xl">Recent enquiries</h3>
                        <a href="{{ route('admin.enquiries.index', 'appointments') }}" class="link-arrow text-sm">Appointments <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                    </div>
                    <ul class="divide-y divide-beige/60">
                        @forelse ($recentEnquiries as $row)
                            <li>
                                <a href="{{ route('admin.enquiries.show', [$row['type'], $row['model']->id]) }}" class="flex flex-wrap items-center gap-x-4 gap-y-1 px-5 py-3 hover:bg-ivory">
                                    <span class="min-w-0 flex-1">
                                        <span class="block font-medium text-ink">{{ $row['name'] }}</span>
                                        <span class="block text-xs text-ink-muted">{{ $row['kind'] }} · {{ $row['model']->reference }} · {{ $row['model']->created_at->diffForHumans() }}</span>
                                    </span>
                                    @include('admin.partials.badge', ['status' => $row['model']->status, 'label' => $row['statuses'][$row['model']->status] ?? $row['model']->status])
                                </a>
                            </li>
                        @empty
                            <li>@include('admin.partials.empty', ['icon' => 'inbox', 'title' => 'No enquiries yet'])</li>
                        @endforelse
                    </ul>
                </section>
            @endif
        </div>

        <aside class="min-w-0 space-y-6">
            @if ($sample->isNotEmpty() || $demoImages->isNotEmpty())
                <h2 class="{{ $sectionHeading }} mb-3">Before launch</h2>
            @endif
            @if ($sample->isNotEmpty())
                <section class="card overflow-hidden border-gold-400/60">
                    <div class="border-b border-dashed border-gold-400/70 bg-gold-300/20 px-5 py-4">
                        <h3 class="flex items-center gap-2 text-2xl"><i data-lucide="clipboard-list" class="h-5 w-5 text-gold-600"></i> Sample content still present</h3>
                        <p class="mt-1 text-sm text-ink-soft">Placeholder data added during the build. Replace or confirm each item with real clinic information before launch.</p>
                    </div>
                    <ul class="divide-y divide-beige/60">
                        @foreach ($sample as $row)
                            <li>
                                <a href="{{ $row['url'] }}" class="flex items-center gap-3 px-5 py-3 hover:bg-ivory">
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-medium text-ink">{{ $row['label'] }}</span>
                                        <span class="block text-xs text-ink-muted">{{ $row['hint'] }}</span>
                                    </span>
                                    @if ($row['count'] > 0)
                                        <span class="badge-sample">{{ $row['count'] }}</span>
                                    @else
                                        <span class="badge bg-leaf-100 text-leaf-800"><i data-lucide="check" class="h-3 w-3"></i> Done</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($demoImages->isNotEmpty())
                <section class="card overflow-hidden border-amber-300/70" id="demo-images">
                    <div class="border-b border-dashed border-amber-300 bg-amber-50 px-5 py-4">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="flex items-center gap-2 text-2xl"><i data-lucide="image" class="h-5 w-5 text-amber-700"></i> Demo images still in use</h3>
                            @if ($demoTotal > 0)<span class="badge shrink-0 bg-amber-100 text-amber-800 ring-1 ring-amber-300">{{ $demoTotal }}</span>@endif
                        </div>
                        <p class="mt-1 text-sm text-ink-soft">Temporary stock photos used for the client demo. Upload the real photographs to replace them.</p>
                    </div>
                    <ul class="divide-y divide-beige/60">
                        @foreach ($demoImages as $row)
                            <li>
                                <a href="{{ $row['url'] }}" class="flex items-center gap-3 px-5 py-3 hover:bg-ivory">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-cream text-ink-muted"><i data-lucide="{{ $row['icon'] }}" class="h-4 w-4"></i></span>
                                    <span class="min-w-0 flex-1 truncate text-sm font-medium text-ink">{{ $row['label'] }}</span>
                                    @if ($row['count'] > 0)
                                        <span class="badge bg-amber-100 text-amber-800 ring-1 ring-amber-300" data-demo-count="{{ $row['count'] }}">{{ $row['count'] }} demo</span>
                                    @else
                                        <span class="badge bg-leaf-100 text-leaf-800"><i data-lucide="check" class="h-3 w-3"></i> Done</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section class="card p-5">
                <h3 class="text-2xl">Quick links</h3>
                <div class="mt-3 grid grid-cols-1 gap-2">
                    @if (auth()->user()->canAccess('products'))
                        <a href="{{ route('admin.products.create') }}" class="btn-secondary btn-sm justify-start"><i data-lucide="plus" class="h-4 w-4"></i> Add a product</a>
                    @endif
                    @if (auth()->user()->canAccess('blog'))
                        <a href="{{ route('admin.blog.create') }}" class="btn-secondary btn-sm justify-start"><i data-lucide="pencil" class="h-4 w-4"></i> Write a blog post</a>
                    @endif
                    @if (auth()->user()->canAccess('content'))
                        <a href="{{ route('admin.content.index') }}" class="btn-secondary btn-sm justify-start"><i data-lucide="file-text" class="h-4 w-4"></i> Edit website text</a>
                    @endif
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-ghost btn-sm justify-start"><i data-lucide="external-link" class="h-4 w-4"></i> Open the website</a>
                </div>
            </section>
        </aside>
    </div>
@endsection
