<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'author',
        'thumbnail',
        'image_path',
        'excerpt',
        'content',
        'is_published',
        'published_at',
    ];

    /**
     * Get thumbnail URL helper.
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
                return $this->thumbnail;
            }

            return asset('storage/'.$this->thumbnail);
        }

        if ($this->image_path) {
            return asset('storage/'.$this->image_path);
        }

        // Clean SVG placeholder with campus building motif
        return 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=800&q=80';
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Scope published posts.
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
