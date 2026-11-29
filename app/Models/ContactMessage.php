<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_name',
        'sender_email',
        'sender_country',
        'subject',
        'message',
        'is_read',
        'replied_at',
        'name',
        'country_institution',
        'email',
        'is_replied',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'is_replied' => 'boolean',
            'replied_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($msg) {
            // Sinkronkan sender_name dan name
            if (empty($msg->name) && ! empty($msg->sender_name)) {
                $msg->name = $msg->sender_name;
            } elseif (empty($msg->sender_name) && ! empty($msg->name)) {
                $msg->sender_name = $msg->name;
            }

            // Sinkronkan sender_email dan email
            if (empty($msg->email) && ! empty($msg->sender_email)) {
                $msg->email = $msg->sender_email;
            } elseif (empty($msg->sender_email) && ! empty($msg->email)) {
                $msg->sender_email = $msg->email;
            }

            // Sinkronkan sender_country dan country_institution
            if (empty($msg->country_institution) && ! empty($msg->sender_country)) {
                $msg->country_institution = $msg->sender_country;
            } elseif (empty($msg->sender_country) && ! empty($msg->country_institution)) {
                $msg->sender_country = $msg->country_institution;
            }
        });
    }

    public function getSenderNameAttribute(): ?string
    {
        return $this->attributes['sender_name'] ?? $this->attributes['name'] ?? null;
    }

    public function getSenderEmailAttribute(): ?string
    {
        return $this->attributes['sender_email'] ?? $this->attributes['email'] ?? null;
    }

    public function getSenderCountryAttribute(): ?string
    {
        return $this->attributes['sender_country'] ?? $this->attributes['country_institution'] ?? null;
    }
}
