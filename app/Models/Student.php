<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
use App\Models\Enrollment;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'major', 
        'email'
    ];

    // 1. Quan hệ với bảng enrollments
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // 2. Quan hệ nhiều - nhiều với courses
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }

    // 3. (OPTIONAL) Tính tổng tín chỉ
    public function totalCredits()
    {
        return $this->courses()->sum('credits');
    }
}