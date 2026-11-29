<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScholarshipApplication extends Model
{
    use HasFactory;

    protected $table = 'scholarship_applications';

    protected $fillable = [
        'scholarship_id',
        'application_id',
        'status',
        'score',
        'interviewer_notes',
        'admin_feedback',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
        ];
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ScholarshipDocument::class);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'draft' => ['label' => 'Draft', 'bg' => 'bg-slate-100 text-slate-700 border-slate-200'],
            'submitted' => ['label' => 'Diajukan (Submitted)', 'bg' => 'bg-blue-50 text-blue-700 border-blue-200'],
            'under_review' => ['label' => 'Desk Review', 'bg' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'interview' => ['label' => 'Tahap Wawancara', 'bg' => 'bg-purple-50 text-purple-700 border-purple-200'],
            'awarded' => ['label' => 'Diterima Beasiswa (Awarded)', 'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-300'],
            'rejected' => ['label' => 'Tidak Lolos (Unsuccessful)', 'bg' => 'bg-rose-50 text-rose-700 border-rose-200'],
            default => ['label' => ucfirst($this->status), 'bg' => 'bg-slate-100 text-slate-700 border-slate-200'],
        };
    }
}

