<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    use HasFactory;

    protected $fillable = ['name','slug','description','coach_name','schedule','location','photo','is_featured','status'];
    protected function casts(): array { return ['is_featured' => 'boolean']; }
    public function scopeActive($query) { return $query->where('status', 'active'); }
}
