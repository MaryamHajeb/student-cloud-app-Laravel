<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'student_id',
    ];

    /**
     * A student has many enrollments.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * A student can enroll in many courses.
     */
    public function courses()
    {
        return $this->belongsToMany(
            Course::class,
            'enrollments',
            'student_id',
            'course_id'
        )->withTimestamps();
    }
}