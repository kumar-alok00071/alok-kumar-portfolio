<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'problem',
        'objectives',
        'responsibilities',
        'architecture',
        'features',
        'decisions',
        'outcome',
        'lessons_learned',
        'confidentiality_notes',
        'role',
        'contribution_type',
        'status',
        'technologies',
        'demo_url',
        'repository_url',
        'image_path',
        'screenshots',
        'published',
        'featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'objectives' => 'array',
            'responsibilities' => 'array',
            'features' => 'array',
            'technologies' => 'array',
            'screenshots' => 'array',
            'published' => 'boolean',
            'featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
