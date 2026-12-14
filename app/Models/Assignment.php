<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $table = 'Driver_Assignment';
    protected $primaryKey = 'Assignment_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public const STATUSES = ['Scheduled', 'Ongoing', 'Delayed', 'Completed', 'Cancelled'];

    // License_plate = the vehicle the run used. It comes from the driver's vehicle when the run is created.
    protected $fillable = [
        'Assignment_id', 'Driver_id', 'License_plate', 'Cargo',
        'Start_Mileage', 'End_Mileage', 'Current_fuel_cost', 'A_Status',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'Driver_id', 'Driver_id');
    }

    // The vehicle the run used, recorded when the run was created.
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'License_plate', 'License_plate');
    }
}
