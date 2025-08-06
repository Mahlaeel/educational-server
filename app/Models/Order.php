<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'status',
        'student_id',
        'tenant_id'
    ];

    protected static function booted() {
        static::addGlobalScope(new TenantScope());
    }

    public function tenant() {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function student() {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function session() {
        return $this->belongsTo(TrainingSession::class, 'session_id');
    }
}
