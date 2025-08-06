<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lecture extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'training_session_id'
    ];

    public function trainingSession() {
        return $this->belongsTo(TrainingSession::class, 'training_session_id');
    }

    public function attendances() {
        return $this->hasMany(Attendance::class);
    }

    public function students () {
        return $this->belongsToMany(Student::class, 'attendances', 'lectuer_id', 'student_id')
        ->withPivot('status')
        ->withTimestamps();
    }
}
