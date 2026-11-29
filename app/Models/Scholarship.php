<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Scholarship extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'slug',
        'coverage_type',
        'coverage_details',
        'eligibility',
        'quota',
        'required_documents',
        'additional_requirements',
        'selection_stages',
        'is_active',
        'description',
        'eligibility_requirements',
        'benefits',
        'provider',
        'coverage',
        'requirements',
        'target_audience',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'required_documents' => 'array',
            'additional_requirements' => 'array',
            'quota' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function (Scholarship $scholarship) {
            $nameVal = $scholarship->name ?: $scholarship->title;
            if (! empty($nameVal)) {
                $scholarship->name = $nameVal;
                $scholarship->title = $nameVal;
            }

            if (empty($scholarship->slug) && ! empty($nameVal)) {
                $scholarship->slug = Str::slug($nameVal);
            }

            if (empty($scholarship->coverage_details) && ! empty($scholarship->coverage)) {
                $scholarship->coverage_details = $scholarship->coverage;
            }

            if (empty($scholarship->coverage) && ! empty($scholarship->coverage_details)) {
                $scholarship->coverage = $scholarship->coverage_details;
            }

            if (empty($scholarship->eligibility) && ! empty($scholarship->target_audience)) {
                $scholarship->eligibility = $scholarship->target_audience;
            }

            if (empty($scholarship->target_audience) && ! empty($scholarship->eligibility)) {
                $scholarship->target_audience = $scholarship->eligibility;
            }

            if (empty($scholarship->required_documents) && ! empty($scholarship->additional_requirements)) {
                $scholarship->required_documents = $scholarship->additional_requirements;
            }

            if (empty($scholarship->additional_requirements) && ! empty($scholarship->required_documents)) {
                $scholarship->additional_requirements = $scholarship->required_documents;
            }

            $scholarship->status = $scholarship->is_active ? 'open' : 'closed';
        });
    }

    /**
     * Applications applying for this scholarship scheme (ScholarshipApplication model).
     */
    public function scholarshipApplications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class);
    }

    /**
     * Applications applying for this scholarship scheme (legacy direct foreign key).
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Scope active scholarships.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Clean accessor for scholarship name.
     */
    public function getNameAttribute(?string $value): string
    {
        return $value ?? $this->attributes['title'] ?? '';
    }

    /**
     * Clean accessor for coverage details.
     */
    public function getCoverageDetailsAttribute(?string $value): string
    {
        return $value ?? $this->attributes['coverage'] ?? $this->attributes['benefits'] ?? '';
    }

    /**
     * Clean accessor for eligibility.
     */
    public function getEligibilityAttribute(?string $value): string
    {
        return $value ?? $this->attributes['target_audience'] ?? $this->attributes['eligibility_requirements'] ?? '';
    }

    /**
     * Clean accessor for required documents list.
     */
    public function getRequiredDocumentsAttribute($value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value)));
        }
        if (is_string($value) && ! empty($value)) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }
            return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $value))));
        }
        if (! empty($this->attributes['additional_requirements'])) {
            $add = $this->attributes['additional_requirements'];
            if (is_array($add)) {
                return array_values(array_filter(array_map('trim', $add)));
            }
            if (is_string($add)) {
                $dec = json_decode($add, true);
                if (is_array($dec)) {
                    return array_values(array_filter(array_map('trim', $dec)));
                }
            }
        }
        return [];
    }

    /**
     * Clean accessor for additional requirements list.
     */
    public function getParsedRequirementsAttribute(): array
    {
        $reqs = $this->required_documents;
        if (! empty($reqs)) {
            return $reqs;
        }

        $add = $this->additional_requirements;
        if (is_array($add)) {
            return array_values(array_filter(array_map('trim', $add)));
        }
        if (is_string($add) && ! empty($add)) {
            $decoded = json_decode($add, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }
            return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $add))));
        }

        return [];
    }
}
