<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    /**
     * A course has many enrollments.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * A course has many students through enrollments.
     */
    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'enrollments',
            'course_id',
            'student_id'
        )->withTimestamps();
    }
}