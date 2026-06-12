<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_code',
        'route_name',
        'start_location',
        'end_location',
        'distance',
        'google_map_link',
        'status',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}