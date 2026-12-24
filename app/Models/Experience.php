<?php

namespace App\Models;

use Database\Factories\ExperienceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    /** @use HasFactory<ExperienceFactory> */
    use HasFactory;

    protected $fillable = [
        'organization',
        'role',
        'engagement_type',
        'start_date',
        'end_date',
        'is_current',
        'summary',
        'responsibilities',
        'technologies',
        'achievements',
        'public_disclosure_approved',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'responsibilities' => 'array',
            'technologies' => 'array',
            'achievements' => 'array',
            'public_disclosure_approved' => 'boolean',
        ];
    }
}
