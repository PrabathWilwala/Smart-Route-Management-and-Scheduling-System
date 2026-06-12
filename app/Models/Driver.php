<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_no',
        'full_name',
        'nic',
        'license_no',
        'license_expiry',
        'phone',
        'address',
        'status',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}