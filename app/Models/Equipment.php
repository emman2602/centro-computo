<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';
    protected $fillable = [
        'equipment_type',
        'serial_number',
        'brand',
        'model',
        'specifications',
        'status',
        'location_id'
    ];

    public function location(){
        return $this->belongsTo(Location::class);
    }

    public function maintenances(){
        return $this->hasMany(Maintenance::class);
    }
}
