<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prosumer extends Model
{
    use HasFactory;

    protected $fillable = [
        'firstName',
        'lastName',
        'state',
        'city',
        'discom',
        'locality',
        'pinCode',
        'meterNumber',
        'connectionNumber',
        'meteringCategory',
        'solarCapacity',
    ];
}
