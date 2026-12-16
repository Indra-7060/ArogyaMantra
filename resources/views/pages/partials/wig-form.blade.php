<form method="POST" action="{{ route('wig-enquiry.store') }}" class="grid gap-5 sm:grid-cols-2" novalidate x-data="{ sending: false }" @submit="sending = true">
    @csrf
    <x-honeypot />
    <x-field name="name" label="Your name" required autocomplete="name" :value="auth()->user()?->name" />
    <x-field name="phone" label="Phone" type="tel" required autocomplete="tel" :value="auth()->user()?->phone" />
    <x-field name="email" label="Email" type="email" autocomplete="email" :value="auth()->user()?->email" />
    <x-field name="for_whom" label="For" type="select" :options="['men' => 'Men', 'women' => 'Women']" />
    <x-field name="interest" label="Interested in" type="select" :options="\App\Models\WigEnquiry::INTERESTS" :value="$interest ?? null" />
    <x-field name="concern" label="Concern" type="select" :options="['Hair loss' => 'Hair loss', 'Male pattern baldness' => 'Male pattern baldness', 'Female pattern hair loss' => 'Female pattern hair loss', 'Alopecia' => 'Alopecia', 'Chemotherapy' => 'Chemotherapy', 'Other' => 'Other']" />
    <x-field name="preferred_contact" label="Preferred contact" type="select" :options="['phone' => 'Phone call', 'whatsapp' => 'WhatsApp', 'email' => 'Email']" />
    <x-field name="message" label="Message" type="textarea" rows="3" class="sm:col-span-2" placeholder="Anything you'd like us to know (optional)" />
    <div class="sm:col-span-2">
        <label class="flex items-start gap-3 text-sm text-ink-soft">
            <input type="checkbox" name="consent" value="1" class="mt-1 h-4 w-4 rounded border-sand text-burgundy-600" @checked(old('consent')) required>
            <span>I agree to be contacted by Hair Regain Clinic about this enquiry. Your details are kept confidential.</span>
        </label>
        @error('consent')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2"><button type="submit" class="btn-primary" :disabled="sending"><i data-lucide="send" class="h-4 w-4"></i> <span x-text="sending ? 'Sending…' : 'Send wig enquiry'">Send wig enquiry</span></button></div>
</form>
