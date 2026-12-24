<?php

namespace App\Models;

use Database\Factories\BuildUpdateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildUpdate extends Model
{
    /** @use HasFactory<BuildUpdateFactory> */
    use HasFactory;

    public const STAGES = [
        'Idea',
        'Architecture',
        'Prototype',
        'MVP',
        'Testing',
        'Production',
    ];

    protected $fillable = [
        'title',
        'stage',
        'summary',
        'details',
        'published',
        'published_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}
