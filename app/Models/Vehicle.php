<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_no',
        'vehicle_type',
        'brand',
        'model',
        'capacity',
        'fuel_type',
        'status',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function fuelLogs()
    {
        return $this->hasMany(FuelLog::class);
    }
    public function maintenanceLogs()
    {
        return $this->hasMany(MaintenanceLog::class);
    }

}