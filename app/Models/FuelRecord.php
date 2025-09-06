<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelRecord extends Model
{
    protected $table = 'fuel_records';
    
    // Desabilitar timestamps automáticos
    public $timestamps = false;

    protected $fillable = [
        'odometer',
        'fuel_amount',
        'fuel_price_per_unit',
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

