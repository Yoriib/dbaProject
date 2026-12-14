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

    // No License_plate: a driver has one vehicle, so a run uses the driver's vehicle ($assignment->driver->vehicle).
    protected $fillable = [
        'Assignment_id', 'Driver_id', 'Cargo',
        'Start_Mileage', 'End_Mileage', 'Current_fuel_cost', 'A_Status',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'Driver_id', 'Driver_id');
    }
}
