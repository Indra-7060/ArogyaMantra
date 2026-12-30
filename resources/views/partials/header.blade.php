@php
    // Collections without products, and the blog without articles, stay out of the menu until something is published.
    $shopCollections = \App\Models\ProductCategory::collectionsInShop();
    $hasPosts = \App\Models\BlogPost::published()->exists();
    $programs = array_values(array_map(fn (array $program): array => [$program['name'], route('programs.show', $program['slug'])], \App\Support\Programs::all()));
    $nav = [
        ['Home', route('home'), null],
        ['About Us', route('about'), null],
        ['Panchabhoutik Chikitsa', route('treatments.panchabhoutik'), $programs],
        ['Panchakarma', route('treatments.panchakarma'), null],
        ['Treatments', route('treatments.panchakarma'), [
            ['Panchabhoutik Chikitsa', route('treatments.panchabhoutik')],
            ['Panchakarma', route('treatments.panchakarma')],
            ['Yoga Therapy', route('treatments.yoga')],
            ...$programs,
        ]],
        ['Skinergy', route('skinergy.index'), [
            ['Skin Treatments', route('skinergy.page', 'skin-treatments')],
            ['Hair Treatments', route('skinergy.page', 'hair-treatments')],
            ['Advanced Facilities', route('skinergy.page', 'facilities')],
        ]],
        ['Hair Regain', route('hair-regain.index'), [
            ['Hair Loss Treatments', route('hair-regain.page', 'hair-loss-treatments')],
            ['Hair Wigs', route('hair-regain.page', 'hair-wigs')],
            ['Hair Patches', route('hair-regain.page', 'hair-patches')],
            ['Hair Bonding', route('hair-regain.page', 'hair-bonding')],
            ['Hair Extensions', route('hair-regain.page', 'hair-extensions')],
        ]],
        ['Shop', route('shop.index'), [
            ['All Products', route('shop.index')],
            ...array_map(fn (string $slug, string $label): array => [$label, route('shop.collection', $slug)], array_keys($shopCollections), $shopCollections),
        ]],
        ['Gallery', route('gallery'), null],
        ...($hasPosts ? [['Blog', route('blog.index'), null]] : []),
        ['Contact', route('contact'), null],
    ];
    // Single treatments and products are not in the menu, so they highlight the page they belong to.
    $routeService = request()->route('service');
    $menuUrl = rtrim(match (true) {
        request()->routeIs('services.show') && $routeService instanceof \App\Models\Service => $routeService->parent_link[1],
        request()->routeIs('shop.product') => route('shop.index'),
        default => url()->current(),
    }, '/');
    $isActive = fn ($url) => rtrim(strtok($url, '#'), '/') === $menuUrl || (strtok($url, '#') !== route('home') && str_starts_with($menuUrl, rtrim(strtok($url, '#'), '/')));
    // Some pages sit under two menu items, so only one is highlighted: the item for the page itself, else the first whose dropdown holds it.
    $activeIndex = collect($nav)->search(fn (array $item): bool => $isActive($item[1]));
    if ($activeIndex === false) {
        $activeIndex = collect($nav)->search(fn (array $item): bool => collect($item[2])->contains(fn (array $child): bool => $isActive($child[1])));
    }
@endphp
{{--
    One row: logo, menu, icons, booking button. Fixed over the top of the page. Over a photo it is see-through with a white
    logo, white text and gold accents; on light pages and while scrolling it is light, with the burgundy logo and dark text.
    The menu and the icons (with the menu button on phones) each sit in a frosted-glass bar (app.css → "Site header").
--}}
<header x-data="{ mobile: false, scrolled: false }" x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24"
        class="site-header" :class="scrolled && 'is-scrolled'">
    <div class="site-header-bg" aria-hidden="true"></div>

    <div class="site-header-main">
        <div class="container-site hdr-row flex h-full items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="{{ setting('site_name') }} — home">
                <x-logo variant="auto" class="site-header-logo" />
            </a>

            <nav class="hidden min-w-0 flex-1 xl:block" aria-label="Main navigation">
                <ul class="hdr-menu hdr-pill">
                    @foreach ($nav as [$label, $url, $children])
                        @php $active = $loop->index === $activeIndex; @endphp
                        <li class="relative" @if ($children) x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false" @endif>
                            <a href="{{ $url }}" @if ($children) @focus="open = true" aria-haspopup="true" :aria-expanded="open" @endif
                               class="nav-link hdr-nav-link {{ $active ? 'is-active' : '' }}" @if ($active && ! $children) aria-current="{{ $menuUrl === rtrim(url()->current(), '/') ? 'page' : 'true' }}" @endif>
                                @if ($label === 'Panchabhoutik Chikitsa')<span>Panchabhoutik<span class="hdr-long-name"> Chikitsa</span></span>@else{{ $label }}@endif @if ($children)<i data-lucide="chevron-down" class="h-3 w-3 opacity-60 transition-transform duration-200" :class="open && 'rotate-180'"></i>@endif
                            </a>
                            @if ($children)
                                <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                     class="absolute top-full left-0 z-50 pt-2" @focusout="if (!$el.contains($event.relatedTarget)) open = false">
                                    <ul class="hdr-dropdown">
                                        @foreach ($children as [$cLabel, $cUrl])
                                            <li><a href="{{ $cUrl }}" class="hdr-dropdown-link {{ rtrim($cUrl, '/') === $menuUrl ? 'is-active' : '' }}">{{ $cLabel }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex shrink-0 items-center gap-1 whitespace-nowrap sm:gap-1.5">
                <div class="hdr-pill flex items-center gap-0.5 xl:gap-0">
                <a href="{{ route('shop.index') }}?focus=search" class="hdr-icon hidden sm:inline-flex" aria-label="Search products"><i data-lucide="search" class="h-5 w-5"></i></a>
                @auth
                    <a href="{{ route('account.wishlist') }}" class="hdr-icon hidden sm:inline-flex xl:max-[1439px]:hidden" aria-label="Wishlist"><i data-lucide="heart" class="h-5 w-5"></i></a>
                @endauth
                @auth
                    <a href="{{ auth()->user()->isStaff() ? route('admin.dashboard') : route('account.index') }}" class="hdr-icon hidden sm:inline-flex" aria-label="My account"><i data-lucide="user" class="h-5 w-5"></i></a>
                @else
                    <a href="{{ route('login') }}" class="hdr-icon hidden sm:inline-flex" aria-label="Sign in"><i data-lucide="user" class="h-5 w-5"></i></a>
                @endauth
                <button type="button" @click="$store.cart.show()" class="hdr-icon relative" aria-label="Open cart">
                    <i data-lucide="shopping-bag" class="h-5 w-5"></i>
                    <span x-cloak x-text="$store.cart.count" :class="$store.cart.pulse && 'animate-pop'"
                          class="hdr-badge absolute top-0 right-0 flex h-[1.125rem] min-w-[1.125rem] items-center justify-center rounded-full px-1 text-[0.6875rem] leading-none font-bold"></span>
                </button>
                <button type="button" class="hdr-icon xl:hidden" @click="mobile = true" aria-label="Open menu"><i data-lucide="menu" class="h-6 w-6"></i></button>
                </div>
                <a href="{{ route('appointment.create').'#appointment-form' }}" class="hdr-cta btn btn-sm ml-1 hidden lg:inline-flex xl:ml-0 xl:px-4! xl:text-[0.875rem]!"><i data-lucide="calendar" class="h-4 w-4 xl:max-[1439px]:hidden"></i> Book Appointment <i data-lucide="arrow-right" class="hidden h-4 w-4 min-[1536px]:block"></i></a>
            </div>
        </div>
    </div>

    {{-- Mobile navigation --}}
    <div x-cloak x-show="mobile" class="fixed inset-0 z-50 xl:hidden" role="dialog" aria-modal="true" aria-label="Menu" @keydown.escape.window="mobile = false">
        <div x-show="mobile" x-transition.opacity.duration.300ms class="absolute inset-0 bg-ink/40" @click="mobile = false"></div>
        <div x-show="mobile" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
             class="absolute inset-y-0 right-0 flex w-full max-w-sm flex-col bg-ivory text-ink shadow-lift">
            <div class="flex items-center justify-between border-b border-beige px-5 py-4">
                <x-logo variant="burgundy" class="h-16" />
                <button type="button" @click="mobile = false" class="rounded-full p-2 hover:bg-cream" aria-label="Close menu"><i data-lucide="x" class="h-6 w-6"></i></button>
            </div>
            <nav class="mobile-nav flex-1 overflow-y-auto px-3 py-4" :class="mobile && 'is-open'" aria-label="Mobile navigation">
                <ul class="space-y-1">
                    @foreach ($nav as [$label, $url, $children])
                        <li style="--i: {{ $loop->index }}" @if ($children) x-data="{ open: false }" @endif>
                            @if ($children)
                                <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-xl px-4 py-3 text-left font-medium hover:bg-cream" :aria-expanded="open">
                                    {{ $label }} <i data-lucide="chevron-down" class="h-4 w-4 transition-transform duration-200" :class="open && 'rotate-180'"></i>
                                </button>
                                <ul x-show="open" x-collapse class="ml-4 border-l border-beige pl-2">
                                    {{-- Tapping the heading only opens the list, so its own page needs a link here. --}}
                                    @unless (collect($children)->contains(fn (array $child): bool => $child[1] === $url))
                                        <li><a href="{{ $url }}" @click="mobile = false" class="block rounded-lg px-4 py-2.5 text-ink-soft hover:bg-cream hover:text-burgundy-700">About {{ $label }}</a></li>
                                    @endunless
                                    @foreach ($children as [$cLabel, $cUrl])
                                        <li><a href="{{ $cUrl }}" @click="mobile = false" class="block rounded-lg px-4 py-2.5 text-ink-soft hover:bg-cream hover:text-burgundy-700">{{ $cLabel }}</a></li>
                                    @endforeach
                                </ul>
                            @else
                                <a href="{{ $url }}" class="block rounded-xl px-4 py-3 font-medium hover:bg-cream {{ $isActive($url) ? 'text-burgundy-600' : '' }}">{{ $label }}</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>
            <div class="space-y-3 border-t border-beige p-5">
                <a href="{{ route('appointment.create').'#appointment-form' }}" class="btn-primary w-full"><i data-lucide="calendar" class="h-4 w-4"></i> Book Appointment</a>
                <div class="grid grid-cols-2 gap-3">
                    @auth
                        <a href="{{ auth()->user()->isStaff() ? route('admin.dashboard') : route('account.index') }}" class="btn-secondary btn-sm"><i data-lucide="user" class="h-4 w-4"></i> Account</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary btn-sm"><i data-lucide="user" class="h-4 w-4"></i> Sign in</a>
                    @endauth
                    @if (setting('phone'))
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone')) }}" class="btn-secondary btn-sm"><i data-lucide="phone" class="h-4 w-4"></i> Call</a>
                    @else
                        <a href="{{ route('contact') }}" class="btn-secondary btn-sm"><i data-lucide="mail" class="h-4 w-4"></i> Contact</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>
