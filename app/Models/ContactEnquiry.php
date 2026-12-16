<?php

namespace App\Models;

use App\Models\Concerns\HasReference;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactEnquiry extends Model
{
    use HasReference, SoftDeletes;

    public const REFERENCE_PREFIX = 'MSG';

    public const STATUSES = ['new' => 'New', 'replied' => 'Replied', 'closed' => 'Closed'];

    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'status', 'internal_notes', 'ip_address'];
}
