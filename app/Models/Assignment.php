<?php

namespace App\Models;

use App\Models\Concerns\HasNextId;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasNextId;

    protected $table = 'Driver_Assignment';
    protected $primaryKey = 'Assignment_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public const ID_PREFIX = 'A';
    public const STATUSES = ['Scheduled', 'Ongoing', 'Delayed', 'Completed', 'Cancelled'];

    // License_plate = the vehicle the run used. It comes from the driver's vehicle when the run is created.
    protected $fillable = [
        'Assignment_id', 'Driver_id', 'License_plate', 'Cargo',
        'Start_Mileage', 'End_Mileage', 'Current_fuel_cost', 'A_Status',
    ];

    /**
     * Search by run ID, cargo, plate or driver name.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function (Builder $query) use ($term) {
            $query->where(function (Builder $query) use ($term) {
                $query->where('Assignment_id', 'like', "%{$term}%")
                    ->orWhere('Cargo', 'like', "%{$term}%")
                    ->orWhere('License_plate', 'like', "%{$term}%")
                    ->orWhereHas('driver', fn (Builder $driver) => $driver->whereRaw(
                        "CONCAT(First_name, ' ', Last_name) like ?",
                        ["%{$term}%"],
                    ));
            });
        });
    }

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
