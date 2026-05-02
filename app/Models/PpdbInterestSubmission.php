<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbInterestSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'parent_name',
        'email',
        'phone',
        'origin_school',
        'intended_major',
        'message',
        'status',
    ];
}
