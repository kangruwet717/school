<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryPhoto extends Model
{
    use HasFactory;

    protected $fillable = ['album_id','image','caption','sort_order'];
    public function album() { return $this->belongsTo(GalleryAlbum::class, 'album_id'); }
}
