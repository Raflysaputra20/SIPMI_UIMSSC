<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kaleidoscope extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'year',
        'description',
        'cover_image',
        'gallery_images',
        'category',
        'image',
        'highlights',
        'pdf_report_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'gallery_images' => 'array',
        ];
    }

    public function getCoverImageUrlAttribute(): string
    {
        $img = $this->cover_image ?? $this->image;
        if ($img) {
            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                return $img;
            }
            return asset('storage/' . $img);
        }

        return 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80';
    }

    public function getImageUrlAttribute(): string
    {
        return $this->cover_image_url;
    }
}
