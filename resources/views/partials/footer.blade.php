@php
    $phoneHref = setting('phone') ? 'tel:'.preg_replace('/[^\d+]/', '', setting('phone')) : null;
@endphp
<footer class="bg-burgundy-glow relative isolate overflow-hidden text-burgundy-100">
    {{-- Faint botanical line pattern --}}
    <div class="pointer-events-none absolute inset-0 -z-10 opacity-50" aria-hidden="true" style="background-image:url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23cdb06e' stroke-opacity='0.10' stroke-width='1'%3E%3Cpath d='M60 18c14 12 14 32 0 44c-14-12-14-32 0-44z'/%3E%3Cpath d='M60 62v26'/%3E%3Cpath d='M18 96c10-2 18 2 22 10c-10 2-18-2-22-10z'/%3E%3Cpath d='M102 96c-10-2-18 2-22 10c10 2 18-2 22-10z'/%3E%3C/g%3E%3C/svg%3E&quot;)"></div>

    {{-- Statement row --}}
    <div class="container-site flex flex-col gap-6 border-b border-gold-400/20 py-10 lg:flex-row lg:items-end lg:justify-between lg:py-12">
        <div class="max-w-2xl">
            <p class="eyebrow mb-3 text-gold-300 before:bg-gold-400/70">Dr. Maisekar's Arogya Mantra</p>
            <p class="font-serif text-3xl leading-tight text-white sm:text-4xl">{{ content('home.intro.title') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('appointment.create').'#appointment-form' }}" class="btn-gold"><i data-lucide="calendar" class="h-4 w-4"></i> Book an Appointment</a>
            @if (whatsapp_link())
                <a href="{{ whatsapp_link('Hello, I would like to know more about Arogya Mantra.') }}" target="_blank" rel="noopener" class="btn-outline-light"><i data-lucide="message-circle" class="h-4 w-4"></i> WhatsApp</a>
            @elseif ($phoneHref)
                <a href="{{ $phoneHref }}" class="btn-outline-light"><i data-lucide="phone" class="h-4 w-4"></i> Call us</a>
            @endif
        </div>
    </div>

    {{-- Columns --}}
    <div class="container-site grid grid-cols-2 gap-x-6 gap-y-10 py-10 lg:grid-cols-12 lg:gap-12 lg:py-12">
        <div class="col-span-2 lg:col-span-4">
            <a href="{{ route('home') }}" class="inline-block transition-opacity hover:opacity-85" aria-label="{{ setting('site_name') }} — home">
                {{-- Dark burgundy background → official white transparent logo, unmodified, no backing plate --}}
                <x-logo variant="white" class="h-28 lg:h-36" loading="lazy" />
            </a>
            <p class="mt-5 max-w-sm text-base leading-relaxed text-burgundy-100/80">{{ setting('site_tagline') }}. Blending ancient knowledge with modern science for health, skin and hair.</p>
            <div class="mt-6 flex gap-3">
                @foreach (['instagram_url' => ['camera', 'Instagram'], 'facebook_url' => ['globe', 'Facebook'], 'youtube_url' => ['circle-play', 'YouTube']] as $key => [$icon, $label])
                    @if (setting($key))
                        <a href="{{ setting($key) }}" target="_blank" rel="noopener" class="rounded-full border border-burgundy-100/20 p-2.5 transition hover:-translate-y-0.5 hover:border-gold-400 hover:text-gold-300" aria-label="{{ $label }}"><i data-lucide="{{ $icon }}" class="h-4 w-4"></i></a>
                    @endif
                @endforeach
            </div>
        </div>
        <div class="col-span-1 lg:col-span-2">
            <h2 class="mb-5 font-sans text-sm font-semibold tracking-[0.18em] text-gold-300 uppercase">Clinic</h2>
            <ul class="space-y-2.5 text-base">
                <li><a class="footer-link" href="{{ route('about') }}">About Us</a></li>
                <li><a class="footer-link" href="{{ route('about.doctor') }}">Dr. Vrushali Maisekar</a></li>
                <li><a class="footer-link" href="{{ route('treatments.panchabhoutik') }}">Panchabhoutik Chikitsa</a></li>
                <li><a class="footer-link" href="{{ route('treatments.panchakarma') }}">Panchakarma</a></li>
                <li><a class="footer-link" href="{{ route('treatments.yoga') }}">Yoga Therapy</a></li>
                <li><a class="footer-link" href="{{ route('skinergy.index') }}">Skinergy</a></li>
                <li><a class="footer-link" href="{{ route('hair-regain.index') }}">Hair Regain</a></li>
                @foreach (\App\Support\Programs::all() as $program)
                    <li><a class="footer-link" href="{{ route('programs.show', $program['slug']) }}">{{ $program['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="col-span-1 lg:col-span-2">
            <h2 class="mb-5 font-sans text-sm font-semibold tracking-[0.18em] text-gold-300 uppercase">Shop</h2>
            <ul class="space-y-2.5 text-base">
                @foreach (\App\Models\ProductCategory::COLLECTIONS as $slug => $label)
                    <li><a class="footer-link" href="{{ route('shop.collection', $slug) }}">{{ $label }}</a></li>
                @endforeach
                <li><a class="footer-link" href="{{ route('blog.index') }}">Blog</a></li>
                <li><a class="footer-link" href="{{ route('gallery') }}">Gallery</a></li>
                <li><a class="footer-link" href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>
        <div class="col-span-2 lg:col-span-4">
            <h2 class="mb-5 font-sans text-sm font-semibold tracking-[0.18em] text-gold-300 uppercase">Visit us</h2>
            <ul class="space-y-3.5 text-base">
                <li class="flex gap-3"><i data-lucide="map-pin" class="mt-1 h-4 w-4 shrink-0 text-gold-400"></i><span class="whitespace-pre-line">{{ setting('address_line') }}</span></li>
                @foreach (clinic_phones() as $phone)<li class="flex gap-3"><i data-lucide="phone" class="mt-1 h-4 w-4 shrink-0 text-gold-400"></i><a class="footer-link" href="{{ $phone['href'] }}">{{ $phone['label'] }}</a></li>@endforeach
                @if (setting('email'))<li class="flex gap-3"><i data-lucide="mail" class="mt-1 h-4 w-4 shrink-0 text-gold-400"></i><a class="footer-link" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></li>@endif
                @if (setting('opening_hours'))<li class="flex gap-3"><i data-lucide="clock" class="mt-1 h-4 w-4 shrink-0 text-gold-400"></i><span class="whitespace-pre-line">{{ setting('opening_hours') }}</span></li>@endif
            </ul>
        </div>
    </div>

    <div class="border-t border-burgundy-100/10">
        <div class="container-site flex flex-col gap-4 py-6 text-base text-burgundy-100/70 md:flex-row md:items-center md:justify-between">
            <p class="flex flex-wrap items-center gap-x-3 gap-y-1">
                <span>© {{ date('Y') }} {{ setting('site_name') }}. All rights reserved.</span>
                <span class="text-burgundy-100/30" aria-hidden="true">|</span>
                <span>Develop by Nivtech</span>
            </p>
            <nav class="flex flex-wrap gap-x-5 gap-y-2" aria-label="Legal">
                <a class="hover:text-white" href="{{ route('legal', 'privacy-policy') }}">Privacy Policy</a>
                <a class="hover:text-white" href="{{ route('legal', 'terms-and-conditions') }}">Terms</a>
                <a class="hover:text-white" href="{{ route('legal', 'shipping-policy') }}">Shipping</a>
                <a class="hover:text-white" href="{{ route('legal', 'refund-policy') }}">Returns &amp; Refunds</a>
            </nav>
        </div>
    </div>
</footer>
