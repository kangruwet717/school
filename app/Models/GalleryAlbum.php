<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryAlbum extends Model
{
    use HasFactory;

    protected $fillable = ['title','slug','description','cover_image','category','published_at'];
    protected function casts(): array { return ['published_at' => 'datetime']; }
    public function photos() { return $this->hasMany(GalleryPhoto::class, 'album_id')->orderBy('sort_order'); }
    public function scopePublished($query) { return $query->where(function ($query) { $query->whereNull('published_at')->orWhere('published_at', '<=', now()); }); }
}
