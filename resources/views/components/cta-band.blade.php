@props(['title' => null, 'body' => null, 'department' => null])
{{-- The burgundy card carries its own padding, so the outer section adds only bottom spacing (the previous section's padding sits above it). --}}
<section class="pt-2 pb-12 lg:pb-16">
    <div class="container-site">
        <div class="bg-burgundy-glow relative isolate overflow-hidden rounded-[2rem] px-6 py-10 text-center text-white shadow-lift sm:px-12 lg:py-12" data-reveal="zoom">
            <div class="pointer-events-none absolute -top-24 -right-24 -z-10 h-72 w-72 rounded-full bg-burgundy-500/30 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-28 -left-20 -z-10 h-72 w-72 rounded-full bg-gold-500/20 blur-2xl"></div>
            <p class="eyebrow mb-4 justify-center text-gold-300">Consultation</p>
            <h2 class="heading-lg mx-auto max-w-2xl text-white">{{ $title ?? content('home.cta.title') }}</h2>
            <p class="mx-auto mt-4 max-w-xl text-burgundy-100">{{ $body ?? content('home.cta.body') }}</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('appointment.create', array_filter(['department' => $department])) }}" class="btn-gold"><i data-lucide="calendar" class="h-4 w-4"></i> Book an Appointment</a>
                @if (whatsapp_link())
                    <a href="{{ whatsapp_link('Hello Arogya Mantra, I would like to know more.') }}" target="_blank" rel="noopener" class="btn-outline-light"><i data-lucide="message-circle" class="h-4 w-4"></i> WhatsApp us</a>
                @endif
            </div>
        </div>
    </div>
</section>
