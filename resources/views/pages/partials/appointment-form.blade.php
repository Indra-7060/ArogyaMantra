@php
    use App\Models\AppointmentEnquiry;
    $fixedDepartment = $fixedDepartment ?? null;
    $treatmentOptions = $treatmentOptions ?? null;
@endphp
<form method="POST" action="{{ route('appointment.store') }}" class="grid gap-5 sm:grid-cols-2" novalidate x-data="{ sending: false }" @submit="sending = true">
    @csrf
    <x-honeypot />
    <x-field name="patient_name" label="Patient name" required autocomplete="name" :value="auth()->user()?->name" />
    <x-field name="phone" label="Phone" type="tel" required autocomplete="tel" placeholder="10-digit mobile number" :value="auth()->user()?->phone" />
    <x-field name="email" label="Email" type="email" autocomplete="email" :value="auth()->user()?->email" class="sm:col-span-2" />
    @if ($fixedDepartment)
        <input type="hidden" name="department" value="{{ $fixedDepartment }}">
    @else
        <x-field name="department" label="Department" type="select" required :options="AppointmentEnquiry::DEPARTMENTS" :value="$department ?? null" />
    @endif
    @if ($treatmentOptions)
        <x-field name="treatment" :label="$treatmentLabel ?? ($fixedDepartment === 'yoga' ? 'Batch' : 'Treatment')" type="select" :options="$treatmentOptions" :value="$treatment ?? null" class="{{ $fixedDepartment ? 'sm:col-span-2' : '' }}" />
    @else
        <x-field name="treatment" label="Treatment / concern" placeholder="e.g. Shirodhara, hair fall, PCOD" :value="$treatment ?? null" />
    @endif
    <x-field name="preferred_date" label="Preferred date" type="date" min="{{ now()->toDateString() }}" />
    <x-field name="preferred_time" label="Preferred time" type="select" :options="AppointmentEnquiry::TIME_SLOTS" placeholder="Any time" />
    <x-field name="message" label="Message" type="textarea" rows="4" placeholder="Briefly describe your concern (optional)" class="sm:col-span-2" />
    <div class="sm:col-span-2">
        <label class="flex items-start gap-3 text-sm text-ink-soft">
            <input type="checkbox" name="consent" value="1" class="mt-1 h-4 w-4 rounded border-sand text-burgundy-600 focus:ring-burgundy-300" @checked(old('consent')) required>
            <span>I agree to be contacted by Arogya Mantra about this enquiry. I understand this is a request and my appointment is confirmed only when the clinic contacts me.</span>
        </label>
        @error('consent')<p class="form-error">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <button type="submit" class="btn-primary w-full sm:w-auto" :disabled="sending">
            <i data-lucide="send" class="h-4 w-4"></i> <span x-text="sending ? 'Sending…' : 'Send appointment request'">Send appointment request</span>
        </button>
    </div>
</form>
