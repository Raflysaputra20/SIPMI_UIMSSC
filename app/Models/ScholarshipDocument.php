<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipDocument extends Model
{
    use HasFactory;

    protected $table = 'scholarship_documents';

    protected $fillable = [
        'scholarship_application_id',
        'document_name',
        'file_path',
        'status',
        'notes',
    ];

    public function scholarshipApplication(): BelongsTo
    {
        return $this->belongsTo(ScholarshipApplication::class);
    }
}

