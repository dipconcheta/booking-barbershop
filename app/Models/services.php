<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class services extends Model
{
    protected $fillable = [
        'name',
        'keypoints',
        'price',
        'slug',
    ];

    public function transactions()
    {
        return $this->hasMany(transactions::class);
    }   

    protected $casts = [
        'keypoints' => 'array',
    ];
}
