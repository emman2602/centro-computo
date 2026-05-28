<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'equipment_id',
        'maintenance_type',
        'failure_description',
        'actions_performed',
        'maintenance_date'

    ];

    public function equipment(){
        return $this->belongsTo(Equipment::class);
    }
}
