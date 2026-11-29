<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Requirement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'title',
        'description',
        'allowed_types',
        'max_size_kb',
        'is_mandatory',
        'is_active',
        'order_number',
    ];

    protected function casts(): array
    {
        return [
            'allowed_types' => 'array',
            'max_size_kb' => 'integer',
            'is_mandatory' => 'boolean',
            'is_active' => 'boolean',
            'order_number' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('order_number');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order_number');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class, 'document_type', 'code');
    }

    /**
     * Academic periods where this requirement is configured.
     */
    public function academicPeriods(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(AcademicPeriod::class, 'academic_period_requirement')
            ->withPivot('is_mandatory', 'is_active')
            ->withTimestamps();
    }

    /**
     * Return formatted file extensions e.g. '.pdf, .jpg, .png' for input[accept]
     */
    public function getAcceptAttribute(): string
    {
        $types = $this->allowed_types ?? ['pdf', 'jpg', 'png'];
        $mapped = array_map(function ($type) {
            $t = strtolower(trim($type));
            if ($t === 'jpg') {
                return '.jpg,.jpeg';
            }
            return '.'.$t;
        }, $types);

        return implode(',', array_unique(explode(',', implode(',', $mapped))));
    }

    /**
     * Return comma separated string of types e.g. 'PDF, JPG, PNG'
     */
    public function getFormattedAllowedTypes(): string
    {
        if (empty($this->allowed_types)) {
            return 'PDF, JPG, PNG';
        }

        return strtoupper(implode(', ', $this->allowed_types));
    }

    /**
     * Size in MB or KB formatted for UI
     */
    public function getFormattedMaxSize(): string
    {
        if ($this->max_size_kb >= 1024) {
            $mb = round($this->max_size_kb / 1024, 1);
            return $mb.' MB';
        }

        return $this->max_size_kb.' KB';
    }

    /**
     * Dynamic document dictionary [$code => $title]
     */
    public static function getDocMap(bool $onlyActive = true): array
    {
        $query = static::query();
        if ($onlyActive) {
            $query->where('is_active', true);
        }

        $records = $query->orderBy('order_number')->get();
        if ($records->isEmpty()) {
            return Application::REQUIRED_DOCUMENTS;
        }

        return $records->pluck('title', 'code')->toArray();
    }
}
