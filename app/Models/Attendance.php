<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'lecture_id',
        'student_id'
    ];

    public function lecture() {
        return $this->belongsTo(Lecture::class, 'lecture_id');
    }

    public function student() {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
