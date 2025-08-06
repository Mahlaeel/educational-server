<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'training_session_id',
    ];

    public function students() {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function trainingSessions() {
        return $this->belongsTo(TrainingSession::class, 'training_session_id');
    }

}
