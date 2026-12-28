@php
    $nav = [
        ['Home', route('home'), null],
        ['About Us', route('about'), null],
        ['Panchabhoutik Chikitsa', route('treatments.panchabhoutik'), null],
        ['Treatments', route('treatments.panchakarma'), [
            ['Panchakarma', route('treatments.panchakarma')],
            ['Yoga Therapy', route('treatments.yoga')],
            ...array_map(fn (array $program): array => [$program['name'], route('programs.show', $program['slug'])], \App\Support\Programs::all()),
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
            ['Ayurvedic Products', route('shop.collection', 'ayurvedic')],
            ['Hair Care', route('shop.collection', 'hair-care')],
            ['Skin Care', route('shop.collection', 'skin-care')],
            ['Hair Wigs & Patches', route('shop.collection', 'wigs-patches')],
        ]],
        ['Gallery', route('gallery'), null],
        ['Blog', route('blog.index'), null],
        ['Contact', route('contact'), null],
    ];
    $isActive = fn ($url) => rtrim(strtok($url, '#'), '/') === rtrim(url()->current(), '/') || (strtok($url, '#') !== route('home') && str_starts_with(url()->current(), rtrim(strtok($url, '#'), '/')));
@endphp
{{--
    Transparent header. It is fixed over the top of the page and has three looks, chosen in CSS (app.css → "Site header"):
      • light  — page starts on a light surface: transparent, burgundy logo, dark text;
      • dark   — page starts with a dark photo hero (main > .hero-photo:first-child): transparent, white logo, white text;
      • scrolled — frosted ivory glass with blur, burgundy logo, dark text, utility row folded away.
--}}
<header x-data="{ mobile: false, scrolled: false }" x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24"
        class="site-header" :class="scrolled && 'is-scrolled'">
    <div class="site-header-bg" aria-hidden="true"></div>


    <div class="site-header-main">
        <div class="container-site flex h-full items-center justify-between gap-4 xl:grid xl:grid-cols-[auto_1fr_auto] xl:gap-6 2xl:gap-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center xl:justify-self-start" aria-label="{{ setting('site_name') }} — home">
                <x-logo variant="auto" class="site-header-logo" />
            </a>

            <nav class="hidden xl:block xl:justify-self-center" aria-label="Main navigation">
                <ul class="hdr-pill flex items-center gap-1 whitespace-nowrap min-[1440px]:gap-1.5">
                    @foreach ($nav as [$label, $url, $children])
                        @php $active = $isActive($url) || collect($children)->contains(fn (array $child): bool => $isActive($child[1])); @endphp
                        <li class="relative" @if ($children) x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false" @endif>
                            <a href="{{ $url }}" @if ($children) @focus="open = true" aria-haspopup="true" :aria-expanded="open" @endif
                               class="nav-link flex items-center gap-1 rounded-full px-1 py-2 text-[0.9rem] font-medium min-[1360px]:text-[0.9375rem] 2xl:px-1.5 2xl:text-base {{ $active ? 'is-active' : '' }}" @if ($isActive($url) && ! $children) aria-current="page" @endif>
                                {{-- The long name would push the logo out of the bar, so the desktop menu shows its first word. --}}
                                @if ($label === 'Panchabhoutik Chikitsa')<span>Panchabhoutik<span class="sr-only"> Chikitsa</span></span>@else{{ $label }}@endif @if ($children)<i data-lucide="chevron-down" class="h-3.5 w-3.5 opacity-70 transition-transform duration-200" :class="open && 'rotate-180'"></i>@endif
                            </a>
                            @if ($children)
                                <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                     class="absolute top-full left-0 z-50 pt-2" @focusout="if (!$el.contains($event.relatedTarget)) open = false">
                                    <ul class="hdr-dropdown">
                                        @foreach ($children as [$cLabel, $cUrl])
                                            <li><a href="{{ $cUrl }}" class="hdr-dropdown-link {{ rtrim($cUrl, '/') === rtrim(url()->current(), '/') ? 'is-active' : '' }}">{{ $cLabel }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex items-center gap-1 whitespace-nowrap sm:gap-1.5 xl:justify-self-end">
                {{-- Search, account and cart share one rounded group (desktop), set apart from the menu and the appointment button. --}}
                <div class="hdr-pill flex items-center gap-1 sm:gap-1.5 xl:gap-0.5">
                <a href="{{ route('shop.index') }}?focus=search" class="hdr-icon hidden sm:inline-flex" aria-label="Search products"><i data-lucide="search" class="h-5 w-5"></i></a>
                @auth
                    <a href="{{ route('account.wishlist') }}" class="hdr-icon hidden sm:inline-flex" aria-label="Wishlist"><i data-lucide="heart" class="h-5 w-5"></i></a>
                @endauth
                @auth
                    <a href="{{ auth()->user()->isStaff() ? route('admin.dashboard') : route('account.index') }}" class="hdr-icon hidden sm:inline-flex" aria-label="My account"><i data-lucide="user" class="h-5 w-5"></i></a>
                @else
                    <a href="{{ route('login') }}" class="hdr-icon hidden sm:inline-flex" aria-label="Sign in"><i data-lucide="user" class="h-5 w-5"></i></a>
                @endauth
                <button type="button" @click="$store.cart.show()" class="hdr-icon relative" aria-label="Open cart">
                    <i data-lucide="shopping-bag" class="h-5 w-5"></i>
                    <span x-cloak x-show="$store.cart.count > 0" x-text="$store.cart.count" :class="$store.cart.pulse && 'animate-pop'"
                          class="hdr-badge absolute -top-0.5 -right-0.5 flex h-5 min-w-5 items-center justify-center rounded-full px-1 text-base font-semibold"></span>
                </button>
                </div>
                <a href="{{ route('appointment.create').'#appointment-form' }}" class="hdr-cta btn btn-sm ml-1 hidden lg:inline-flex xl:ml-2"><i data-lucide="calendar" class="h-4 w-4"></i> <span>Book<span class="xl:max-[1439px]:sr-only"> Appointment</span></span></a>
                <button type="button" class="hdr-icon xl:hidden" @click="mobile = true" aria-label="Open menu"><i data-lucide="menu" class="h-6 w-6"></i></button>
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
