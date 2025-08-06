<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'capacity',
        'available_devices',
        'status',
        'tenant_id',
        'images'
    ];

    protected $casts = [
        'images' => 'array'
    ];

    protected static function booted()
{
    static::addGlobalScope('tenant', function ($query) {
        if ($tenant = app('currentTenant')) {
            $query->where('tenant_id', $tenant->id);
        }
    });

    static::creating(function ($model) {
        if ($tenant = app('currentTenant')) {
            $model->tenant_id = $tenant->id;
        }
    });
}

    public function tenant() {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function training_sessions() {
        return $this->hasMany(TrainingSession::class);
    }

}
