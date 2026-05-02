<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title','slug','excerpt','content','featured_image','category_id','author_id','status','published_at','meta_title','meta_description'];
    protected function casts(): array { return ['published_at' => 'datetime']; }
    public function category() { return $this->belongsTo(Category::class); }
    public function author() { return $this->belongsTo(User::class, 'author_id'); }
    public function scopePublished($query) { return $query->where('status', 'published')->where(function ($query) { $query->whereNull('published_at')->orWhere('published_at', '<=', now()); }); }
}
