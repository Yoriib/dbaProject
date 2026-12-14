<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceType extends Model
{
    protected $table = 'Maintenance_types';
    protected $primaryKey = 'Maintenance_type_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['Maintenance_type_id', 'Name'];

    public function services()
    {
        return $this->hasMany(Service::class, 'Maintenance_type_id', 'Maintenance_type_id');
    }
}
