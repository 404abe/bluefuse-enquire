<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Enquiry extends Model
{
    protected $fillable = [
        'reference',
        'full_name',
        'email',
        'phone',
        'service',
        'message',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (Enquiry $enquiry) {
            $enquiry->reference = 'ENQ-' . strtoupper(Str::random(8));
        });
    }

    public const STATUSES = ['new', 'in_progress', 'reviewed', 'closed'];

    public const SERVICES = [
        'Strategy & Planning',
        'Operations',
        'HR & People',
        'Finance',
    ];
}
