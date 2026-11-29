<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobilityProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'level',
        'duration',
        'target_quota',
        'deadline',
        'requirements',
        'benefits',
        'is_open',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'deadline' => 'date',
            'target_quota' => 'integer',
        ];
    }
}
