<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $table = 'Driver';
    protected $primaryKey = 'Driver_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public const STATUSES = ['Active', 'On Leave', 'Suspended', 'Inactive'];

    protected $fillable = [
        'Driver_id', 'Last_name', 'Middle_name', 'First_name',
        'D_status', 'Email', 'Phone_num',
    ];

    // One driver, one vehicle: Vehicle.Driver_id is UNIQUE in the database.
    public function vehicle()
    {
        return $this->hasOne(Vehicle::class, 'Driver_id', 'Driver_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'Driver_id', 'Driver_id');
    }
}
