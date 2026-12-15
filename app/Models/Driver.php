<?php

namespace App\Models;

use App\Models\Concerns\HasNextId;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasNextId;

    protected $table = 'Driver';
    protected $primaryKey = 'Driver_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public const ID_PREFIX = 'D';
    public const STATUSES = ['Active', 'On Leave', 'Suspended', 'Inactive'];

    protected $fillable = [
        'Driver_id', 'Last_name', 'Middle_name', 'First_name',
        'D_status', 'Email', 'Phone_num',
    ];

    /**
     * Search by ID, full name or email.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function (Builder $query) use ($term) {
            $query->where(function (Builder $query) use ($term) {
                $query->where('Driver_id', 'like', "%{$term}%")
                    ->orWhereRaw("CONCAT(First_name, ' ', Last_name) like ?", ["%{$term}%"])
                    ->orWhere('Email', 'like', "%{$term}%");
            });
        });
    }

    // One driver, one vehicle: Vehicle.Driver_id is UNIQUE in the database.
    // A vehicle may be unassigned (NULL), which is why this is hasOne and not hasMany.
    public function vehicle()
    {
        return $this->hasOne(Vehicle::class, 'Driver_id', 'Driver_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'Driver_id', 'Driver_id');
    }
}
