<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';

    // Disable automatic timestamps (created_at, updated_at)
    public $timestamps = false;

    protected $fillable = [
        'name',
        'start_point',
        'end_point',
        'departure_time',
        'arrival_time',
        'price',
        'operator'
    ];
}