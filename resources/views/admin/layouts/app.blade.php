@php
    $authUser = auth()->user();
    $newCounts = $authUser->canAccess('enquiries') ? [
        'appointments' => \App\Models\AppointmentEnquiry::where('status', 'new')->count(),
        'wigs' => \App\Models\WigEnquiry::where('status', 'new')->count(),
        'contacts' => \App\Models\ContactEnquiry::where('status', 'new')->count(),
    ] : [];
    $enquiryType = request()->route('type');
    // [label, route, icon, module, active pattern, badge]
    $navGroups = [
        '' => [
            ['Dashboard', route('admin.dashboard'), 'layout-dashboard', 'dashboard', request()->routeIs('admin.dashboard')],
        ],
        'Shop' => [
            ['Products', route('admin.products.index'), 'package', 'products', request()->routeIs('admin.products.*')],
            ['Categories', route('admin.categories.index'), 'tag', 'categories', request()->routeIs('admin.categories.*')],
            ['Inventory', route('admin.inventory.index'), 'boxes', 'inventory', request()->routeIs('admin.inventory.*')],
            ['Orders', route('admin.orders.index'), 'shopping-cart', 'orders', request()->routeIs('admin.orders.*')],
            ['Customers', route('admin.customers.index'), 'users', 'customers', request()->routeIs('admin.customers.*')],
            ['Coupons', route('admin.coupons.index'), 'gift', 'coupons', request()->routeIs('admin.coupons.*')],
        ],
        'Enquiries' => [
            ['Appointments', route('admin.enquiries.index', 'appointments'), 'calendar', 'enquiries', request()->routeIs('admin.enquiries.*') && $enquiryType === 'appointments', $newCounts['appointments'] ?? 0],
            ['Wig Enquiries', route('admin.enquiries.index', 'wigs'), 'scissors', 'enquiries', request()->routeIs('admin.enquiries.*') && $enquiryType === 'wigs', $newCounts['wigs'] ?? 0],
            ['Contact Messages', route('admin.enquiries.index', 'contacts'), 'mail', 'enquiries', request()->routeIs('admin.enquiries.*') && $enquiryType === 'contacts', $newCounts['contacts'] ?? 0],
        ],
        'Content' => [
            ['Website Content', route('admin.content.index'), 'file-text', 'content', request()->routeIs('admin.content.*')],
            ['Treatments & Services', route('admin.services.index'), 'leaf', 'services', request()->routeIs('admin.services.*')],
            ['FAQs', route('admin.faqs.index'), 'circle-help', 'faqs', request()->routeIs('admin.faqs.*')],
            ['Blog', route('admin.blog.index'), 'book-open', 'blog', request()->routeIs('admin.blog.*', 'admin.blog-categories.*')],
            ['Testimonials', route('admin.testimonials.index'), 'quote', 'testimonials', request()->routeIs('admin.testimonials.*')],
            ['Gallery', route('admin.gallery.index'), 'image', 'gallery', request()->routeIs('admin.gallery.*')],
            ['Banners', route('admin.banners.index'), 'megaphone', 'banners', request()->routeIs('admin.banners.*')],
        ],
        'System' => [
            ['Settings', route('admin.settings.index'), 'settings', 'settings', request()->routeIs('admin.settings.*')],
            ['Admin Users', route('admin.users.index'), 'lock', 'users', request()->routeIs('admin.users.*')],
        ],
    ];
    $pageTitle = html_entity_decode(trim($__env->yieldContent('title', 'Admin')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
@endphp
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $pageTitle }} · Admin · Arogya Mantra</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/arogya-mantra-logo-burgundy-240.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen overflow-x-hidden bg-ivory text-base leading-normal text-ink print:bg-white" x-data="{ nav: false, lg: window.matchMedia('(min-width: 1024px)').matches }"
      x-init="window.matchMedia('(min-width: 1024px)').addEventListener('change', e => { lg = e.matches; if (lg) nav = false })"
      x-effect="document.documentElement.classList.toggle('overflow-hidden', nav && ! lg)"
      @keydown.escape.window="if (nav) { nav = false; $nextTick(() => $refs.openNav?.focus()) }">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

    {{-- Mobile overlay --}}
    <div x-show="nav" x-cloak x-transition.opacity @click="nav = false" class="fixed inset-0 z-30 bg-ink/40 backdrop-blur-[1px] lg:hidden print:hidden"></div>

    {{-- Sidebar --}}
    <aside id="admin-nav" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-beige bg-white transition-transform duration-200 ease-out lg:translate-x-0 print:hidden"
           :class="{ 'translate-x-0!': nav }" :inert="! nav && ! lg" aria-label="Admin navigation"
           x-effect="if (nav) $nextTick(() => $refs.closeNav?.focus())">
        <div class="flex items-center justify-between gap-3 border-b border-beige/70 px-5 py-4">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
                <x-logo variant="burgundy" class="h-12" />
                <span class="min-w-0">
                    <span class="block truncate font-serif text-lg leading-tight font-semibold text-ink">Arogya Mantra</span>
                    <span class="block text-base font-medium tracking-[0.18em] text-gold-600 uppercase">Admin panel</span>
                </span>
            </a>
            <button type="button" x-ref="closeNav" class="rounded-lg p-2.5 text-ink-muted hover:bg-cream lg:hidden" @click="nav = false; $nextTick(() => $refs.openNav?.focus())" aria-label="Close menu"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>

        {{-- Starts scrolled so the current page's link is in view (the list is taller than short screens). --}}
        <nav class="flex-1 overflow-y-auto overscroll-contain px-3 py-4"
             x-init="const a = $el.querySelector('[aria-current=page]'); if (a) { const off = a.getBoundingClientRect().top - $el.getBoundingClientRect().top; if (off + a.offsetHeight > $el.clientHeight) $el.scrollTop = off - $el.clientHeight / 2 + a.offsetHeight / 2 }">
            @foreach ($navGroups as $groupLabel => $items)
                @php $visible = array_filter($items, fn ($item) => $authUser->canAccess($item[3])); @endphp
                @continue(empty($visible))
                <div class="{{ $loop->first ? '' : 'mt-5' }}">
                    @if ($groupLabel)
                        <p class="mb-1.5 px-3 text-base font-semibold tracking-[0.16em] text-ink-muted uppercase">{{ $groupLabel }}</p>
                    @endif
                    <ul class="space-y-0.5">
                        @foreach ($visible as $item)
                            <li>
                                <a href="{{ $item[1] }}" @class([
                                    'group flex items-center gap-3 rounded-xl px-3 py-2 text-sm transition',
                                    'bg-burgundy-50 font-medium text-burgundy-700 ring-1 ring-burgundy-100' => $item[4],
                                    'text-ink-soft hover:bg-cream/70 hover:text-ink' => ! $item[4],
                                ]) @if ($item[4]) aria-current="page" @endif>
                                    <i data-lucide="{{ $item[2] }}" @class(['h-[1.1rem] w-[1.1rem] shrink-0', 'text-burgundy-600' => $item[4], 'text-ink-muted group-hover:text-burgundy-600' => ! $item[4]])></i>
                                    <span class="flex-1 truncate">{{ $item[0] }}</span>
                                    @if (! empty($item[5]))
                                        <span class="rounded-full bg-burgundy-600 px-2 py-0.5 text-base leading-none font-semibold text-white" title="{{ $item[5] }} new">{{ $item[5] > 99 ? '99+' : $item[5] }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <div class="flex items-center justify-between gap-3 border-t border-beige/70 px-5 py-3 text-xs text-ink-muted">
            <span>Signed in as <span class="font-medium text-ink-soft">{{ $authUser->role_label }}</span></span>
            {{-- The header's "View website" link is hidden on phones; offer it here instead. --}}
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="inline-flex min-h-10 shrink-0 items-center gap-1.5 rounded-full px-3 text-sm whitespace-nowrap text-ink-soft hover:bg-cream hover:text-burgundy-700 sm:hidden">
                <i data-lucide="external-link" class="h-4 w-4"></i> View website
            </a>
        </div>
    </aside>

    <div class="flex min-h-screen min-w-0 flex-col lg:pl-72 print:pl-0">
        {{-- Top bar --}}
        <header class="sticky top-0 z-20 border-b border-beige/80 bg-white/90 backdrop-blur print:hidden">
            <div class="mx-auto flex w-full max-w-[84rem] items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
                <button type="button" x-ref="openNav" class="-ml-1 rounded-lg p-2 text-ink-soft hover:bg-cream lg:hidden" @click="nav = true" aria-label="Open menu" :aria-expanded="nav.toString()" aria-controls="admin-nav">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <h1 class="min-w-0 flex-1 truncate font-serif text-xl font-semibold text-ink sm:text-2xl">{{ $pageTitle }}</h1>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden items-center gap-1.5 rounded-full px-3 py-1.5 text-sm text-ink-soft hover:bg-cream hover:text-burgundy-700 sm:inline-flex">
                    <i data-lucide="external-link" class="h-4 w-4"></i> View website
                </a>
                <div class="flex items-center gap-2 border-l border-beige pl-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-burgundy-600 text-sm font-semibold text-white" aria-hidden="true">{{ mb_strtoupper(mb_substr($authUser->name, 0, 1)) }}</span>
                    <span class="hidden min-w-0 leading-tight md:block">
                        <span class="block max-w-[12rem] truncate text-sm font-medium text-ink">{{ $authUser->name }}</span>
                        <span class="block text-xs text-ink-muted">{{ $authUser->role_label }}</span>
                    </span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="ml-1 inline-flex min-h-10 min-w-10 items-center justify-center gap-1.5 rounded-full px-3 py-1.5 text-sm sm:min-h-0 sm:min-w-0 text-ink-soft hover:bg-burgundy-50 hover:text-burgundy-700" title="Log out">
                            <i data-lucide="log-out" class="h-4 w-4"></i><span class="hidden sm:inline">Log out</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main id="admin-main" class="w-full min-w-0 flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <div class="mx-auto w-full max-w-7xl">
                @if ($__env->hasSection('subtitle') || $__env->hasSection('actions'))
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                        <p class="min-w-0 max-w-3xl text-sm text-ink-muted">@yield('subtitle')</p>
                        @hasSection('actions')<div class="flex flex-wrap items-center gap-2 print:hidden">@yield('actions')</div>@endif
                    </div>
                @endif

                @include('admin.partials.flash')

                @yield('content')
            </div>
        </main>

        <footer class="px-4 py-4 text-center text-xs text-ink-muted sm:px-6 lg:px-8 print:hidden">
            Dr. Maisekar's Arogya Mantra · Admin panel
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
