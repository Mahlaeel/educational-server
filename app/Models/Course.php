<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'requirements',
        'hours',
        'category_id',
        'tenant-id'
    ];

    protected static function booted() {
        static::addGlobalScope(new TenantScope());
    }

    public function tenant() {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function category() {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function training_sessions() {
        return $this->hasMany(TrainingSession::class);
    }

}
