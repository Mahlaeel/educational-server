<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'specialization',
        'certificates',
        'address',
        'cv',
        'experience_years',
        'user_id'
    ];

    protected $casts = [
        'certificates' => 'array'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function trainingSessions() {
        return $this->hasMany(TrainingSession::class);
    }
}
