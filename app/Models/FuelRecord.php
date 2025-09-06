<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelRecord extends Model
{
    protected $table = 'fuel_records';

    protected $fillable = [
        'odometer',
        'fuel_amount',
        'fuel_price_per',
        'total_cost',
        'fuel_type',
        'full_tank',
        'notes',
        'vehicle_id',
        'is_deleted',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
}

