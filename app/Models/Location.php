<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name',
        'capacity'
    ];

    public function equipment(){
        return $this->hasMany(Equipment::class);
    }
    
}
