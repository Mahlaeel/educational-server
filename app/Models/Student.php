<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Student extends Model
{
    use  HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'balance',
        'gender',
        'birthdate',
        'interest',
        'address',
        'user_id'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function attendanced() {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function enrollments() {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    public function grades() {
        return $this->hasMany(Grade::class, 'student_id');
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }

    public function lectures() {
        return $this->belongsToMany(Lecture::class, 'attendances', 'student_id', 'lecture_id')
        ->withPivot('status')
        ->withTimestamps();
    }

    public function trainingSessions() {
        return $this->belongsToMany(TrainingSession::class, 'enrollments', 'student_id', 'training_session_id')
        ->withTimestamps();
    }

    public function quizes() {
        return $this->belongsToMany(Quiz::class, 'grades', 'student_id', 'quiz_id')
        ->withPivot('score')
        ->withTimestamps();
    }
}
