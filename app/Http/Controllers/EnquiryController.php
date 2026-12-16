<?php

namespace App\Http\Controllers;

use App\Models\AppointmentEnquiry;
use App\Models\ContactEnquiry;
use App\Models\Faq;
use App\Models\WigEnquiry;
use App\Support\StaffNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    protected const PHONE = ['required', 'string', 'regex:/^[0-9+\-\s()]{10,18}$/'];

    public function contact()
    {
        return view('pages.contact', ['faqs' => Faq::for('general')]);
    }

    public function appointment(Request $request)
    {
        return view('pages.appointment', [
            'department' => array_key_exists($request->query('department'), AppointmentEnquiry::DEPARTMENTS) ? $request->query('department') : null,
            'treatment' => Str::limit((string) $request->query('treatment'), 120, ''),
        ]);
    }

    public function storeAppointment(Request $request)
    {
        $this->rejectSpam($request);
        $data = $request->validate([
            'patient_name' => ['required', 'string', 'max:120'],
            'phone' => self::PHONE,
            'email' => ['nullable', 'email:rfc', 'max:150'],
            'department' => ['required', Rule::in(array_keys(AppointmentEnquiry::DEPARTMENTS))],
            'treatment' => ['nullable', 'string', 'max:150'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today', 'before:+1 year'],
            'preferred_time' => ['nullable', Rule::in(array_keys(AppointmentEnquiry::TIME_SLOTS))],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ], ['phone.regex' => 'Please enter a valid phone number.', 'consent.accepted' => 'Please agree to be contacted about your enquiry.']);
        unset($data['consent']);

        $enquiry = AppointmentEnquiry::create($data + ['user_id' => $request->user()?->id, 'ip_address' => $request->ip(), 'status' => 'new']);
        StaffNotifier::send('New appointment request '.$enquiry->reference, "{$enquiry->patient_name} ({$enquiry->phone}) — ".AppointmentEnquiry::DEPARTMENTS[$enquiry->department], route('admin.enquiries.show', ['appointments', $enquiry->id]));

        return redirect()->route('enquiry.thanks', 'appointment')->with('reference', $enquiry->reference);
    }

    public function storeWig(Request $request)
    {
        $this->rejectSpam($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => self::PHONE,
            'email' => ['nullable', 'email:rfc', 'max:150'],
            'for_whom' => ['nullable', Rule::in(['men', 'women'])],
            'interest' => ['nullable', Rule::in(array_keys(WigEnquiry::INTERESTS))],
            'concern' => ['nullable', 'string', 'max:150'],
            'preferred_contact' => ['nullable', Rule::in(['phone', 'whatsapp', 'email'])],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ], ['phone.regex' => 'Please enter a valid phone number.', 'consent.accepted' => 'Please agree to be contacted about your enquiry.']);
        unset($data['consent']);

        $enquiry = WigEnquiry::create($data + ['ip_address' => $request->ip(), 'status' => 'new']);
        StaffNotifier::send('New wig enquiry '.$enquiry->reference, "{$enquiry->name} ({$enquiry->phone})", route('admin.enquiries.show', ['wigs', $enquiry->id]));

        return redirect()->route('enquiry.thanks', 'wig')->with('reference', $enquiry->reference);
    }

    public function storeContact(Request $request)
    {
        $this->rejectSpam($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{10,18}$/'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ], ['phone.regex' => 'Please enter a valid phone number.']);

        $enquiry = ContactEnquiry::create($data + ['ip_address' => $request->ip(), 'status' => 'new']);
        StaffNotifier::send('New contact message '.$enquiry->reference, "{$enquiry->name} <{$enquiry->email}>: {$enquiry->subject}", route('admin.enquiries.show', ['contacts', $enquiry->id]));

        return redirect()->route('enquiry.thanks', 'contact')->with('reference', $enquiry->reference);
    }

    public function thanks(string $type)
    {
        $reference = session('reference');
        if (! $reference) {
            return redirect()->route('home');
        }

        return view('pages.enquiry-thanks', compact('type', 'reference'));
    }

    protected function rejectSpam(Request $request): void
    {
        // Honeypot field filled => bot. Respond like a validation failure without storing anything.
        if ($request->filled('website')) {
            abort(422, 'Unable to submit the form.');
        }
    }
}
