<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = ['title','slug','content','attachment','is_important','status','published_at'];
    protected function casts(): array { return ['is_important' => 'boolean', 'published_at' => 'datetime']; }
    public function scopePublished($query) { return $query->where('status', 'published')->where(function ($query) { $query->whereNull('published_at')->orWhere('published_at', '<=', now()); }); }
}
