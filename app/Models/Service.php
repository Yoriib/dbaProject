<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'Service';
    protected $primaryKey = 'Service_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public const STATUSES = ['Scheduled', 'Ongoing', 'Delayed', 'Completed', 'Cancelled'];

    protected $fillable = [
        'Service_id', 'License_plate', 'Maintenance_type_id',
        'Service_date_start', 'Service_date_end', 'S_status', 'Service_total_cost',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'License_plate', 'License_plate');
    }

    public function maintenanceType()
    {
        return $this->belongsTo(MaintenanceType::class, 'Maintenance_type_id', 'Maintenance_type_id');
    }
}
