<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transactions extends Model
{
    protected $fillable = [
        'barbers_id',
        'services_id',
        'customer_name',
        'bookingDate',
        'bookingTime',
        'status',
        'totalPrice',

    ];

    public function barbers()
    {
        return $this->belongsTo(barbers::class);
    }

    public function services()
    {
        return $this->belongsTo(services::class);
    }
}
