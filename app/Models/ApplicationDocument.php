<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'document_type',
        'status',
        'file_path',
        'original_name',
        'file_size',
        'is_verified',
        'verification_status',
        'admin_note',
        'admin_feedback',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'file_size' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ApplicationDocument $doc) {
            // Proteksi dinamis: Jika kolom belum tersedia di tabel MySQL lokal, buang dari atribut insert/update
            if (! \Illuminate\Support\Facades\Schema::hasColumn('application_documents', 'status')) {
                unset($doc->attributes['status']);
            }
            if (! \Illuminate\Support\Facades\Schema::hasColumn('application_documents', 'admin_feedback')) {
                unset($doc->attributes['admin_feedback']);
            }
            if (! \Illuminate\Support\Facades\Schema::hasColumn('application_documents', 'verified_at')) {
                unset($doc->attributes['verified_at']);
            }
        });
    }

    public function getStatusAttribute(): string
    {
        if (isset($this->attributes['status']) && ! empty($this->attributes['status'])) {
            return $this->attributes['status'];
        }

        $vs = $this->attributes['verification_status'] ?? 'pending';
        return in_array($vs, ['approved', 'verified']) ? 'verified' : ($vs === 'rejected' ? 'rejected' : 'pending');
    }

    public function setStatusAttribute(?string $value): void
    {
        $val = strtolower($value ?? 'pending');
        if (in_array($val, ['verified', 'approved'])) {
            $this->attributes['status'] = 'verified';
            $this->attributes['verification_status'] = 'approved';
            $this->attributes['is_verified'] = true;
        } elseif ($val === 'rejected') {
            $this->attributes['status'] = 'rejected';
            $this->attributes['verification_status'] = 'rejected';
            $this->attributes['is_verified'] = false;
        } else {
            $this->attributes['status'] = 'pending';
            $this->attributes['verification_status'] = 'pending';
            $this->attributes['is_verified'] = false;
        }
    }

    public function setVerificationStatusAttribute(?string $value): void
    {
        $val = strtolower($value ?? 'pending');
        $this->attributes['verification_status'] = $val;
        $this->attributes['status'] = in_array($val, ['approved', 'verified']) ? 'verified' : ($val === 'rejected' ? 'rejected' : 'pending');
        if (in_array($val, ['approved', 'verified'])) {
            $this->attributes['is_verified'] = true;
        }
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(Requirement::class, 'document_type', 'code');
    }

    public function getAdminFeedbackAttribute(): ?string
    {
        return $this->admin_note;
    }

    public function setAdminFeedbackAttribute(?string $value): void
    {
        $this->attributes['admin_note'] = $value;
    }

    public function documentName(): string
    {
        if ($this->relationLoaded('requirement') && $this->requirement) {
            return $this->requirement->title;
        }

        $requirement = Requirement::where('code', $this->document_type)->first();
        if ($requirement) {
            return $requirement->title;
        }

        return Application::REQUIRED_DOCUMENTS[$this->document_type] ?? $this->document_type;
    }

    public function isApproved(): bool
    {
        return $this->verification_status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }

    public function isPending(): bool
    {
        return $this->verification_status === 'pending';
    }
}
