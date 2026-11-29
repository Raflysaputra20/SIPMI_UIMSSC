<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'institution_name',
        'partner_name',
        'country',
        'partnership_type',
        'program_type',
        'mou_status',
        'logo',
        'website_url',
        'website',
        'start_date',
        'end_date',
        'is_active',
    ];

    public function getTable()
    {
        if (isset($this->table)) {
            return $this->table;
        }

        return \Illuminate\Support\Facades\Schema::hasTable('partners') ? 'partners' : 'partnerships';
    }

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Partner $partner) {
            if (empty($partner->institution_name) && ! empty($partner->partner_name)) {
                $partner->institution_name = $partner->partner_name;
            }
        });
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function partnerName(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ?? $this->institution_name,
            set: fn ($value) => [
                'partner_name' => $value,
                'institution_name' => $this->institution_name ?? $value,
            ]
        );
    }

    public function programType(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ?? $this->partnership_type ?? 'Academic & Research',
            set: fn ($value) => [
                'program_type' => $value,
                'partnership_type' => $this->partnership_type ?? $value,
            ]
        );
    }

    public function website(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ?? $this->website_url,
            set: fn ($value) => [
                'website' => $value,
                'website_url' => $this->website_url ?? $value,
            ]
        );
    }

    public function logoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->logo) {
                    if (str_starts_with($this->logo, 'http')) {
                        return $this->logo;
                    }
                    return Storage::disk('public')->url($this->logo);
                }
                return asset('images/default-partner.png');
            }
        );
    }
}
