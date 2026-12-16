<?php

namespace App\Models;

use App\Models\Concerns\HasReference;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WigEnquiry extends Model
{
    use HasReference, SoftDeletes;

    public const REFERENCE_PREFIX = 'WIG';

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'consultation_booked' => 'Consultation booked', 'closed' => 'Closed'];

    protected $fillable = ['name', 'phone', 'email', 'for_whom', 'interest', 'concern', 'preferred_contact', 'message', 'status', 'internal_notes', 'ip_address'];

    public const INTERESTS = [
        'hair-wig' => 'Hair wig', 'hair-patch' => 'Hair patch', 'hair-topper' => 'Hair topper', 'hair-extension' => 'Hair extensions',
        'hair-bonding' => 'Hair bonding', 'hair-clipping' => 'Hair clipping', 'chemotherapy-wig' => 'Wig for chemotherapy', 'not-sure' => 'Not sure — need advice',
    ];
}
