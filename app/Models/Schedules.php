<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedules extends Model
{
    protected $fillable = [
        'name',
        'doctor_id',
        'description',
        'start_time',
        'end_time',
    ];
}
