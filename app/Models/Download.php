<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasFactory;

    protected $fillable = ['title','slug','description','file','category','download_count','status'];
    public function scopePublished($query) { return $query->where('status', 'published'); }
}
