<?php

namespace App\Models;

use Database\Factories\SkillFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    /** @use HasFactory<SkillFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'project_slugs',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'project_slugs' => 'array',
        ];
    }
}
