<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'price',
        'available_seats',
        'min_seats',
        'number_of_lectures',
        'duration',
        'status',
        'course_id',
        'classroom_id',
        'teacher_id'
    ];

    public function course () {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function classroom () {
        return $this->belongsTo(ClassRoom::class, 'calssroom_id');
    }

    public function teacher() {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function lectures() {
        return $this->hasMany(Lecture::class);
    }

    public function quiz() {
        return $this->hasOne(Quiz::class);
    }

    public function enrollments() {
        return $this->hasMany(Enrollment::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }

    public function students() {
        return $this->belongsToMany(Student::class, 'enrollments', 'training_session_id', 'student_id')
        ->withTimestamps();
    }

}
