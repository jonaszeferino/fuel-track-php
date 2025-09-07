<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $table = 'vehicles';
    
    // Desabilitar timestamps automáticos
    public $timestamps = false;

    protected $fillable = [
        'name',
        'tank_capacity',
        'year',
        'subtitle',
        'is_deleted',
    ];

    public function fuelRecords()
    {
        return $this->hasMany(FuelRecord::class, 'vehicle_id');
    }
}

