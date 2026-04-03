<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barbers extends Model
{
    protected $fillable = [
        'name',
        'photo',
        'isActive',
        'slug',
    ];

    public function services()
    {
        return $this->hasMany(services::class);
    }

    public function transactions()
    {
        return $this->hasMany(transactions::class);
    }
}
