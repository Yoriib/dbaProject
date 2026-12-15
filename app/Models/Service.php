<?php

namespace App\Models;

use App\Models\Concerns\HasNextId;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasNextId;

    protected $table = 'Service';
    protected $primaryKey = 'Service_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public const ID_PREFIX = 'S';
    public const STATUSES = ['Scheduled', 'Ongoing', 'Delayed', 'Completed', 'Cancelled'];

    protected $fillable = [
        'Service_id', 'License_plate', 'Maintenance_type_id',
        'Service_date_start', 'Service_date_end', 'S_status', 'Service_total_cost',
    ];

    /**
     * Search by service ID, plate or maintenance type name.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function (Builder $query) use ($term) {
            $query->where(function (Builder $query) use ($term) {
                $query->where('Service_id', 'like', "%{$term}%")
                    ->orWhere('License_plate', 'like', "%{$term}%")
                    ->orWhereHas('maintenanceType', fn (Builder $type) => $type->where('Name', 'like', "%{$term}%"));
            });
        });
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'License_plate', 'License_plate');
    }

    public function maintenanceType()
    {
        return $this->belongsTo(MaintenanceType::class, 'Maintenance_type_id', 'Maintenance_type_id');
    }
}
