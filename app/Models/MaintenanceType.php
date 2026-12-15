<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MaintenanceType extends Model
{
    protected $table = 'Maintenance_types';
    protected $primaryKey = 'Maintenance_type_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['Maintenance_type_id', 'Name'];

    /**
     * Search by code or name.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function (Builder $query) use ($term) {
            $query->where(function (Builder $query) use ($term) {
                $query->where('Maintenance_type_id', 'like', "%{$term}%")
                    ->orWhere('Name', 'like', "%{$term}%");
            });
        });
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'Maintenance_type_id', 'Maintenance_type_id');
    }
}
