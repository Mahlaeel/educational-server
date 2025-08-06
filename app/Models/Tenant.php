<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'logo',
        'address'
    ];

    protected $casts = [
        'address' => 'array'
    ];

    public static function validateData(array $data) {
        return Validator::make($data, [
            'address' => [
                'required', 
                'array', 
                'size:2'
            ],
            'address.lat' => [
                'required',
                'numirec',
                'between:-90,90'
            ],
            'address.lng' => [
                'required',
                'numeric',
                'between:-180,180'
            ]
        ]);
    }


    public function users() {
        return $this->hasMany(User::class);
    }

    public function courses() {
        return $this->hasMany(Course::class);
    }

    public function categories() {
        return $this->hasMany(Category::class);
    }

    public function classRooms() {
        return $this->hasMany(ClassRoom::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }

}
