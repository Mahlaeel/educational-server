<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'tenant_id'
    ];

    protected static function booted() {
        static::addGlobalScope(new TenantScope());
    }

    public function tenant() {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function courses() {
        return $this->hasMany(Course::class);
    }

}
