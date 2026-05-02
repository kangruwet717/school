<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumniSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'graduation_year',
        'class_name',
        'email',
        'phone',
        'current_activity',
        'message',
        'status',
    ];
}
