<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;

class AcademicPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'academic_year',
        'semester',
        'start_date',
        'end_date',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Prevent deletion if academic period already has associated student applications.
     */
    protected static function booted(): void
    {
        static::deleting(function (AcademicPeriod $period) {
            if ($period->applications()->exists()) {
                throw new \Exception('Periode akademik tidak dapat dihapus karena masih memiliki data pendaftar mahasiswa.');
            }
        });
    }

    /**
     * Scope only the currently active period.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Scope query to retrieve periods that are active and currently within open registration dates.
     */
    public function scopeActiveRegistration(Builder $query): void
    {
        $query->where('is_active', true)
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today());
    }

    /**
     * Helper to get the single active period.
     */
    public static function current(): ?self
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Helper to get the active period that is currently open for registration.
     */
    public static function currentOpen(): ?self
    {
        return static::activeRegistration()->first();
    }

    /**
     * Real-time dynamic registration status: 'upcoming', 'open', or 'closed'.
     */
    public function getRegistrationStatusAttribute(): string
    {
        $now = now();

        if ($this->start_date && $now->lt($this->start_date->copy()->startOfDay())) {
            return 'upcoming';
        }

        if ($this->end_date && $now->gt($this->end_date->copy()->endOfDay())) {
            return 'closed';
        }

        if ($this->is_active) {
            return 'open';
        }

        return 'closed';
    }

    /**
     * Human-readable label for registration status.
     */
    public function getRegistrationStatusLabelAttribute(): string
    {
        return match ($this->registration_status) {
            'open' => 'Sedang Dibuka',
            'upcoming' => 'Akan Datang',
            default => 'Sudah Ditutup',
        };
    }

    /**
     * Contextual description for registration status.
     */
    public function getRegistrationStatusDescriptionAttribute(): string
    {
        return match ($this->registration_status) {
            'open' => 'Pendaftaran aktif s/d '.($this->end_date ? $this->end_date->translatedFormat('d M Y') : '-'),
            'upcoming' => 'Pendaftaran dibuka pada '.($this->start_date ? $this->start_date->translatedFormat('d M Y') : '-'),
            default => 'Pendaftaran telah berakhir pada '.($this->end_date ? $this->end_date->translatedFormat('d M Y') : '-'),
        };
    }

    /**
     * Pre-styled Tailwind HTML badge for registration status.
     */
    public function getStatusBadgeAttribute(): \Illuminate\Support\HtmlString
    {
        return match ($this->registration_status) {
            'open' => new \Illuminate\Support\HtmlString(
                '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">'.
                '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>'.
                'Sedang Dibuka'.
                '</span>'
            ),
            'upcoming' => new \Illuminate\Support\HtmlString(
                '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 shadow-2xs">'.
                '<svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'.
                'Akan Datang'.
                '</span>'
            ),
            default => new \Illuminate\Support\HtmlString(
                '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">'.
                '<svg class="w-3.5 h-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'.
                'Sudah Ditutup'.
                '</span>'
            ),
        };
    }

    /**
     * Check if period is currently within the active registration window.
     */
    public function isRegistrationOpen(): bool
    {
        return $this->registration_status === 'open';
    }

    /**
     * Clean English formatted intake title, avoiding redundant phrases.
     * e.g. "Academic Year 2026/2027 (Fall Intake)"
     */
    public function getCleanIntakeLabelAttribute(): string
    {
        $year = $this->academic_year;
        if (empty($year) && preg_match('/(\d{4}\/\d{4}|\d{4}-\d{4}|\d{4})/', $this->name, $matches)) {
            $year = $matches[1];
        }
        if (empty($year)) {
            $year = date('Y') . '/' . (date('Y') + 1);
        }

        $sem = strtolower((string) ($this->semester ?? ''));
        if (str_contains($sem, 'genap') || str_contains($sem, 'spring') || $sem === '2') {
            $intakeType = 'Spring Intake';
        } elseif (str_contains($sem, 'gasal') || str_contains($sem, 'ganjil') || str_contains($sem, 'fall') || $sem === '1') {
            $intakeType = 'Fall Intake';
        } elseif (! empty($this->semester)) {
            $intakeType = ucwords(trim($this->semester)) . ' Intake';
        } else {
            $intakeType = 'Fall Intake';
        }

        return "Academic Year {$year} ({$intakeType})";
    }

    /**
     * Selection schedules bound to this academic period.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class)->orderBy('order_index', 'asc');
    }

    /**
     * Applications submitted under this academic period.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * All study programs configured for this period.
     */
    public function studyPrograms(): BelongsToMany
    {
        return $this->belongsToMany(StudyProgram::class, 'academic_period_study_program')
            ->withPivot('quota', 'is_open')
            ->withTimestamps();
    }

    /**
     * Only opened study programs for this period.
     */
    public function openStudyPrograms(): BelongsToMany
    {
        return $this->belongsToMany(StudyProgram::class, 'academic_period_study_program')
            ->wherePivot('is_open', true)
            ->withPivot('quota', 'is_open')
            ->withTimestamps();
    }

    /**
     * All requirements configured for this period.
     */
    public function requirements(): BelongsToMany
    {
        return $this->belongsToMany(Requirement::class, 'academic_period_requirement')
            ->withPivot('is_mandatory', 'is_active')
            ->withTimestamps()
            ->orderBy('order_number', 'asc');
    }

    /**
     * Only active requirements for this period.
     */
    public function activeRequirements(): BelongsToMany
    {
        return $this->belongsToMany(Requirement::class, 'academic_period_requirement')
            ->wherePivot('is_active', true)
            ->withPivot('is_mandatory', 'is_active')
            ->withTimestamps()
            ->orderBy('order_number', 'asc');
    }

    /**
     * Clone all configuration settings (programs, schedules, requirements) from another period.
     */
    public function cloneSettingsFrom(self $source): void
    {
        DB::transaction(function () use ($source) {
            // 1. Clone Study Programs
            $programPivots = [];
            foreach ($source->studyPrograms as $prog) {
                $programPivots[$prog->id] = [
                    'quota' => $prog->pivot->quota ?? $prog->quota,
                    'is_open' => $prog->pivot->is_open ?? true,
                ];
            }
            if (! empty($programPivots)) {
                $this->studyPrograms()->sync($programPivots);
            }

            // 2. Clone Requirements
            $reqPivots = [];
            foreach ($source->requirements as $req) {
                $reqPivots[$req->id] = [
                    'is_mandatory' => $req->pivot->is_mandatory ?? true,
                    'is_active' => $req->pivot->is_active ?? true,
                ];
            }
            if (! empty($reqPivots)) {
                $this->requirements()->sync($reqPivots);
            }

            // 3. Clone Schedules
            foreach ($source->schedules as $sched) {
                $this->schedules()->create([
                    'stage_name' => $sched->stage_name,
                    'date_label' => $sched->date_label,
                    'order_index' => $sched->order_index,
                    'is_highlighted' => $sched->is_highlighted,
                    'is_active' => $sched->is_active,
                ]);
            }
        });
    }
}
