<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['title','slug','description','start_date','end_date','start_time','end_time','location','status'];
    protected function casts(): array { return ['start_date' => 'date', 'end_date' => 'date']; }
    public function scopePublished($query) { return $query->where('status', 'published'); }
}
