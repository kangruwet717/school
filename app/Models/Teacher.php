<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = ['name','photo','position','subject','education','email','category','sort_order','status'];
    public function scopeActive($query) { return $query->where('status', 'active'); }
}
