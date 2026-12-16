<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppointmentEnquiry;
use App\Models\ContactEnquiry;
use App\Models\WigEnquiry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Appointment, wig and contact enquiries.
 * Business rule: enquiries are NEVER confirmed automatically — staff set every status by hand.
 */
class EnquiryController extends AdminController
{
    public static function types(): array
    {
        return [
            'appointments' => [
                'model' => AppointmentEnquiry::class, 'title' => 'Appointment requests', 'singular' => 'Appointment request',
                'name' => 'patient_name', 'search' => ['reference', 'patient_name', 'phone', 'email'], 'icon' => 'calendar',
            ],
            'wigs' => [
                'model' => WigEnquiry::class, 'title' => 'Wig & hair-patch enquiries', 'singular' => 'Wig enquiry',
                'name' => 'name', 'search' => ['reference', 'name', 'phone', 'email'], 'icon' => 'scissors',
            ],
            'contacts' => [
                'model' => ContactEnquiry::class, 'title' => 'Contact messages', 'singular' => 'Contact message',
                'name' => 'name', 'search' => ['reference', 'name', 'phone', 'email', 'subject'], 'icon' => 'mail',
            ],
        ];
    }

    public function index(Request $request, string $type)
    {
        $config = $this->config($type);
        $enquiries = $this->filtered($request, $type)->paginate(20)->withQueryString();

        return view('admin.enquiries.index', [
            'type' => $type, 'config' => $config, 'enquiries' => $enquiries, 'statuses' => $config['model']::STATUSES,
        ]);
    }

    public function show(string $type, string $id)
    {
        $config = $this->config($type);
        $enquiry = $config['model']::findOrFail((int) $id);

        return view('admin.enquiries.show', ['type' => $type, 'config' => $config, 'enquiry' => $enquiry, 'statuses' => $config['model']::STATUSES]);
    }

    public function update(Request $request, string $type, string $id)
    {
        $config = $this->config($type);
        $enquiry = $config['model']::findOrFail((int) $id);
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys($config['model']::STATUSES))],
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ]);
        $enquiry->update($data);

        return redirect()->route('admin.enquiries.show', [$type, $enquiry->id])->with('success', 'Enquiry '.$enquiry->reference.' updated.');
    }

    public function export(Request $request, string $type): StreamedResponse
    {
        $config = $this->config($type);
        $query = $this->filtered($request, $type);
        $statuses = $config['model']::STATUSES;

        [$headers, $row] = match ($type) {
            'appointments' => [
                ['Reference', 'Received', 'Patient name', 'Phone', 'Email', 'Department', 'Treatment', 'Preferred date', 'Preferred time', 'Message', 'Status', 'Internal notes'],
                fn ($e) => [$e->reference, $e->created_at?->format('Y-m-d H:i'), $e->patient_name, $e->phone, $e->email,
                    AppointmentEnquiry::DEPARTMENTS[$e->department] ?? $e->department, $e->treatment, $e->preferred_date?->format('Y-m-d'),
                    AppointmentEnquiry::TIME_SLOTS[$e->preferred_time] ?? $e->preferred_time, $e->message, $statuses[$e->status] ?? $e->status, $e->internal_notes],
            ],
            'wigs' => [
                ['Reference', 'Received', 'Name', 'Phone', 'Email', 'For', 'Interest', 'Concern', 'Preferred contact', 'Message', 'Status', 'Internal notes'],
                fn ($e) => [$e->reference, $e->created_at?->format('Y-m-d H:i'), $e->name, $e->phone, $e->email, $e->for_whom,
                    WigEnquiry::INTERESTS[$e->interest] ?? $e->interest, $e->concern, $e->preferred_contact, $e->message, $statuses[$e->status] ?? $e->status, $e->internal_notes],
            ],
            default => [
                ['Reference', 'Received', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Status', 'Internal notes'],
                fn ($e) => [$e->reference, $e->created_at?->format('Y-m-d H:i'), $e->name, $e->email, $e->phone, $e->subject, $e->message,
                    $statuses[$e->status] ?? $e->status, $e->internal_notes],
            ],
        };

        $filename = $type.'-enquiries-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($query, $headers, $row) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows ₹ and Marathi names correctly
            fputcsv($out, $headers, escape: '');
            $query->chunk(500, function ($chunk) use ($out, $row) {
                foreach ($chunk as $enquiry) {
                    fputcsv($out, array_map(fn ($v) => $this->csvSafe($v), $row($enquiry)), escape: '');
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /* ------------------------------------------------------------------ */

    protected function config(string $type): array
    {
        return self::types()[$type] ?? abort(404);
    }

    protected function filtered(Request $request, string $type): Builder
    {
        $config = $this->config($type);
        $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date']]);

        return $config['model']::query()
            ->when($request->filled('q'), function ($q) use ($request, $config) {
                $term = '%'.trim($request->query('q')).'%';
                $q->where(function ($w) use ($config, $term) {
                    foreach ($config['search'] as $column) {
                        $w->orWhere($column, 'like', $term);
                    }
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($type === 'appointments' && $request->filled('department'), fn ($q) => $q->where('department', $request->query('department')))
            ->when($type === 'wigs' && $request->filled('interest'), fn ($q) => $q->where('interest', $request->query('interest')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->latest('id');
    }
}
