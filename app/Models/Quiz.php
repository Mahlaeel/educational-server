<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'max_score',
        'min_score',
        'training_session_id'
    ];

    public function trainingSession() {
        return $this->belongsTo(TrainingSession::class, 'training_session_id');
    }

    public function grades() {
        return $this->hasMany(Grade::class, 'quiz_id');
    }

    public function students() {
        return $this->belongsToMany(Student::class, 'grades', 'quiz_id', 'student_id')
        ->withPivot('score')
        ->withTimestamps();
    }

}
