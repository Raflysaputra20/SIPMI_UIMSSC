<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'study_program_id',
        'academic_period_id',
        'application_number',
        'full_name',
        'passport_number',
        'country_of_origin',
        'phone_number',
        'gender',
        'date_of_birth',
        'address',
        'degree_level',
        'status',
        'payment_status',
        'loa_file_path',
        'loa_number',
        'loa_hash',
        'loa_token',
        'loa_issued_at',
        'scholarship_id',
        'scholarship_status',
        'scholarship_scheme',
        'admin_notes',
        'rejection_reason',
        'interview_date',
        'interview_platform',
        'interview_link',
        'interview_interviewer',
        'interview_language_score',
        'interview_academic_score',
        'interview_recommendation',
        'interview_notes',
        'submitted_at',
        'verified_at',
    ];

    public function setLoaTokenAttribute(?string $value): void
    {
        $this->attributes['loa_token'] = $value;
        if ($value && empty($this->attributes['loa_hash'])) {
            $this->attributes['loa_hash'] = $value;
        }
    }

    public function getLoaTokenAttribute(): ?string
    {
        return $this->attributes['loa_token'] ?? $this->attributes['loa_hash'] ?? null;
    }

    public function setLoaHashAttribute(?string $value): void
    {
        $this->attributes['loa_hash'] = $value;
        if ($value && empty($this->attributes['loa_token'])) {
            $this->attributes['loa_token'] = $value;
        }
    }

    public function setRejectionReasonAttribute(?string $value): void
    {
        $this->attributes['rejection_reason'] = $value;
        if ($value && empty($this->attributes['admin_notes'])) {
            $this->attributes['admin_notes'] = $value;
        }
    }

    public function getRejectionReasonAttribute(): ?string
    {
        return $this->attributes['rejection_reason'] ?? $this->attributes['admin_notes'] ?? null;
    }

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'interview_date' => 'datetime',
            'interview_language_score' => 'integer',
            'interview_academic_score' => 'integer',
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
            'loa_issued_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Application $app) {
            $optionalColumns = [
                'loa_token',
                'rejection_reason',
                'interview_platform',
                'interview_interviewer',
                'interview_language_score',
                'interview_academic_score',
                'interview_recommendation',
                'interview_notes',
            ];

            foreach ($optionalColumns as $col) {
                if (array_key_exists($col, $app->attributes) && ! \Illuminate\Support\Facades\Schema::hasColumn('applications', $col)) {
                    if ($col === 'interview_notes' && ! empty($app->attributes[$col]) && \Illuminate\Support\Facades\Schema::hasColumn('applications', 'admin_notes') && empty($app->attributes['admin_notes'])) {
                        $app->attributes['admin_notes'] = $app->attributes[$col];
                    }
                    unset($app->attributes[$col]);
                }
            }

            // Proteksi aman: jika status adalah action_required atau status baru, tapi enum MySQL lokal belum di-alter,
            // fallback simpan sebagai under_review di MySQL agar tidak terkena error 1265 Data truncated
            $statusVal = $app->attributes['status'] ?? '';
            if (in_array($statusVal, ['action_required', 'passed_document_screening', 'interview_scheduled'])) {
                try {
                    if (\Illuminate\Support\Facades\DB::getDriverName() === 'mysql') {
                        $colType = \Illuminate\Support\Facades\DB::select("SHOW COLUMNS FROM `applications` LIKE 'status'");
                        if (! empty($colType) && str_contains(strtolower($colType[0]->Type ?? ''), 'enum') && ! str_contains(strtolower($colType[0]->Type ?? ''), $statusVal)) {
                            $app->attributes['status'] = 'under_review';
                        }
                    }
                } catch (\Throwable $e) {
                    $app->attributes['status'] = 'under_review';
                }
            }
        });
    }

    /**
     * Official international countries list (ISO standard English names).
     */
    public const COUNTRIES = [
        'Afghanistan', 'Albania', 'Algeria', 'Andorra', 'Angola', 'Antigua and Barbuda', 'Argentina', 'Armenia',
        'Australia', 'Austria', 'Azerbaijan', 'Bahamas', 'Bahrain', 'Bangladesh', 'Barbados', 'Belarus',
        'Belgium', 'Belize', 'Benin', 'Bhutan', 'Bolivia', 'Bosnia and Herzegovina', 'Botswana', 'Brazil',
        'Brunei Darussalam', 'Bulgaria', 'Burkina Faso', 'Burundi', 'Cabo Verde', 'Cambodia', 'Cameroon',
        'Canada', 'Central African Republic', 'Chad', 'Chile', 'China', 'Colombia', 'Comoros', 'Congo',
        'Costa Rica', 'Croatia', 'Cuba', 'Cyprus', 'Czech Republic', 'Denmark', 'Djibouti', 'Dominica',
        'Dominican Republic', 'Ecuador', 'Egypt', 'El Salvador', 'Equatorial Guinea', 'Eritrea', 'Estonia',
        'Eswatini', 'Ethiopia', 'Fiji', 'Finland', 'France', 'Gabon', 'Gambia', 'Georgia', 'Germany',
        'Ghana', 'Greece', 'Grenada', 'Guatemala', 'Guinea', 'Guinea-Bissau', 'Guyana', 'Haiti',
        'Honduras', 'Hungary', 'Iceland', 'India', 'Indonesia', 'Iran', 'Iraq', 'Ireland', 'Israel',
        'Italy', 'Ivory Coast', 'Jamaica', 'Japan', 'Jordan', 'Kazakhstan', 'Kenya', 'Kiribati',
        'Kuwait', 'Kyrgyzstan', 'Laos', 'Latvia', 'Lebanon', 'Lesotho', 'Liberia', 'Libya',
        'Liechtenstein', 'Lithuania', 'Luxembourg', 'Madagascar', 'Malawi', 'Malaysia', 'Maldives',
        'Mali', 'Malta', 'Marshall Islands', 'Mauritania', 'Mauritius', 'Mexico', 'Micronesia',
        'Moldova', 'Monaco', 'Mongolia', 'Montenegro', 'Morocco', 'Mozambique', 'Myanmar', 'Namibia',
        'Nauru', 'Nepal', 'Netherlands', 'New Zealand', 'Nicaragua', 'Niger', 'Nigeria', 'North Korea',
        'North Macedonia', 'Norway', 'Oman', 'Pakistan', 'Palau', 'Palestine', 'Panama', 'Papua New Guinea',
        'Paraguay', 'Peru', 'Philippines', 'Poland', 'Portugal', 'Qatar', 'Romania', 'Russia',
        'Rwanda', 'Saint Kitts and Nevis', 'Saint Lucia', 'Saint Vincent and the Grenadines', 'Samoa',
        'San Marino', 'Sao Tome and Principe', 'Saudi Arabia', 'Senegal', 'Serbia', 'Seychelles',
        'Sierra Leone', 'Singapore', 'Slovakia', 'Slovenia', 'Solomon Islands', 'Somalia', 'South Africa',
        'South Korea', 'South Sudan', 'Spain', 'Sri Lanka', 'Sudan', 'Suriname', 'Sweden', 'Switzerland',
        'Syria', 'Taiwan', 'Tajikistan', 'Tanzania', 'Thailand', 'Timor-Leste', 'Togo', 'Tonga',
        'Trinidad and Tobago', 'Tunisia', 'Turkey', 'Turkmenistan', 'Tuvalu', 'Uganda', 'Ukraine',
        'United Arab Emirates', 'United Kingdom', 'United States', 'Uruguay', 'Uzbekistan', 'Vanuatu',
        'Vatican City', 'Venezuela', 'Vietnam', 'Yemen', 'Zambia', 'Zimbabwe',
    ];

    /**
     * The 10 official requirement document types standardized for Indonesian international admissions.
     */
    public const REQUIRED_DOCUMENTS = [
        'high_school_certificate' => 'Academic Certificate & Transcript of Previous Degree',
        'passport' => 'Valid Passport (Data & Identity Page)',
        'photo' => 'Official Formal Photograph (4×6 cm)',
        'motivation_letter' => 'Motivation Letter / Personal Statement',
        'cv' => 'Curriculum Vitae (CV) / Resume',
        'recommendation_letter' => 'Academic / Official Recommendation Letter',
        'statement_not_married' => 'Financial Guarantee Statement (Proof of Funds / Sponsor)',
        'statement_finish_on_time' => 'Declaration Statement (Law Abidance & Campus Regulations)',
        'health_certificate' => 'Medical Health Certificate (Fit to Study)',
        'language_certificate' => 'Certificate of English / Arabic / Indonesian Competence',
    ];

    public const DOCUMENT_ALIASES = [
        'financial_guarantee' => 'statement_not_married',
        'statement_letter' => 'statement_finish_on_time',
        'academic_certificate' => 'high_school_certificate',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function scholarshipApplications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function canDownloadLoa(): bool
    {
        return $this->isAccepted();
    }

    /**
     * Ensure unique cryptographic hash and formal letter number for LoA verification.
     */
    public function ensureLoaDetails(): void
    {
        $needsSave = false;

        if (empty($this->loa_hash)) {
            $this->loa_hash = hash('sha256', 'UINSSC_LOA_'.$this->id.'_'.$this->application_number.'_'.time().'_'.config('app.key'));
            $needsSave = true;
        }

        if (empty($this->loa_number)) {
            $year = $this->loa_issued_at ? $this->loa_issued_at->format('Y') : date('Y');
            $this->loa_number = 'B-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT).'/Un.24/R.IOP/PP.00.9/'.$year;
            $needsSave = true;
        }

        if (empty($this->loa_issued_at)) {
            $this->loa_issued_at = now();
            $needsSave = true;
        }

        if ($needsSave) {
            $this->save();
        }
    }

    public function verifiedDocumentsCount(): int
    {
        return $this->documents->where('verification_status', 'approved')->count();
    }

    public function totalRequiredDocumentsCount(): int
    {
        if ($this->academicPeriod && $this->academicPeriod->activeRequirements()->exists()) {
            return $this->academicPeriod->activeRequirements->count();
        }

        return count(self::REQUIRED_DOCUMENTS);
    }

    public function progressPercentage(): int
    {
        return match ($this->status) {
            'draft' => 20,
            'submitted' => 35,
            'action_required' => 35,
            'under_review' => 50,
            'passed_document_screening' => 70,
            'interview_scheduled' => 85,
            'accepted', 'rejected' => 100,
            default => 15,
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'draft' => 'bg-slate-100 text-slate-800 border-slate-300',
            'submitted' => 'bg-blue-100 text-blue-800 border-blue-300',
            'action_required' => 'bg-rose-100 text-rose-800 border-rose-300',
            'under_review' => 'bg-amber-100 text-amber-800 border-amber-300',
            'passed_document_screening' => 'bg-cyan-100 text-cyan-800 border-cyan-300',
            'interview_scheduled' => 'bg-purple-100 text-purple-800 border-purple-300',
            'accepted' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'rejected' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }

    public function isPassedDocumentScreening(): bool
    {
        return in_array($this->status, ['passed_document_screening', 'interview_scheduled', 'accepted']);
    }

    public function isInterviewScheduled(): bool
    {
        return $this->status === 'interview_scheduled';
    }
}
