<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    // The fleet tables come from the SQL script: capitalized names, text keys, no created_at/updated_at.
    protected $table = 'Vehicle';
    protected $primaryKey = 'License_plate';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public const STATUSES = ['Active', 'In Repair', 'Inactive'];

    // Total_fuel_cost and Total_maintenance_cost are left out on purpose: the database triggers manage them.
    protected $fillable = [
        'License_plate', 'Driver_id', 'vehicle_type', 'fuel_type',
        'fuel_capacity', 'Cur_mileage', 'V_status',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'Driver_id', 'Driver_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'License_plate', 'License_plate');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'License_plate', 'License_plate');
    }
}
