<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'score',
        'student_id',
        'quiz_id'
    ];

    public function students() {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function quizzes() {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }
}
