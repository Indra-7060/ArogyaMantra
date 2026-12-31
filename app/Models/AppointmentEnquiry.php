<?php

namespace App\Models;

use App\Models\Concerns\HasReference;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentEnquiry extends Model
{
    use HasReference, SoftDeletes;

    public const REFERENCE_PREFIX = 'APT';

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'scheduled' => 'Appointment scheduled', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'no_show' => 'No show'];

    protected $fillable = ['user_id', 'patient_name', 'phone', 'email', 'department', 'treatment', 'preferred_date', 'preferred_time', 'message', 'status', 'internal_notes', 'ip_address'];

    public const DEPARTMENTS = [
        'ayurveda' => 'Ayurveda (Panchabhoutik Chikitsa)', 'panchakarma' => 'Panchakarma', 'yoga' => 'Yoga Therapy',
        'skinergy' => 'Skinergy (Skin & Hair)', 'hair-regain' => 'Hair Regain', 'wig-consultation' => 'Wig Consultation',
        'programs' => 'Programs (Bride & Bridegroom, Menopausal Woman Support, Weight Loss)',
    ];

    public const TIME_SLOTS = ['morning' => 'Morning (10 am – 1 pm)', 'afternoon' => 'Afternoon (1 pm – 4 pm)', 'evening' => 'Evening (4 pm – 8 pm)'];

    protected function casts(): array
    {
        return ['preferred_date' => 'date'];
    }
}
