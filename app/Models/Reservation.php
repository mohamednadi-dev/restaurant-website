<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'reservation_date',
        'reservation_time',
        'guests',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'guests' => 'integer',
        ];
    }
}
