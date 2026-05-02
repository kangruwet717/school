<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = ['title','slug','recipient_name','level','category','achievement_date','description','photo','is_featured'];
    protected function casts(): array { return ['achievement_date' => 'date', 'is_featured' => 'boolean']; }
}
