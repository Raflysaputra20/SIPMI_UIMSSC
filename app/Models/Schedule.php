<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_period_id',
        'stage_name',
        'title',
        'start_date',
        'end_date',
        'date_label',
        'status_text',
        'order_index',
        'is_highlighted',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_highlighted' => 'boolean',
            'is_active' => 'boolean',
            'order_index' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Scope ordered active schedules.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('order_index', 'asc');
    }

    /**
     * The academic period this schedule belongs to.
     */
    public function academicPeriod(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }
}
