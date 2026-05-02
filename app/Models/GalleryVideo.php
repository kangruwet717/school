<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'youtube_url',
        'thumbnail',
        'category',
        'published_at',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function scopePublished($query)
    {
        return $query->where(function ($query) {
            $query->whereNull('published_at')->orWhere('published_at', '<=', now());
        });
    }

    public function getEmbedUrlAttribute(): string
    {
        preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([A-Za-z0-9_-]+)/', $this->youtube_url, $matches);
        $id = $matches[1] ?? null;

        return $id ? "https://www.youtube.com/embed/{$id}" : $this->youtube_url;
    }
}
