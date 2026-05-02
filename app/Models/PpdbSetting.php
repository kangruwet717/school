<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbSetting extends Model
{
    use HasFactory;

    protected $fillable = ['year','headline','description','schedule','requirements','steps','brochure','contact_name','contact_phone','is_active'];
    protected function casts(): array { return ['schedule' => 'array', 'requirements' => 'array', 'steps' => 'array', 'is_active' => 'boolean']; }
}
