<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransponderCar extends Model
{
    use HasFactory;
    protected $fillable=['note', 'car_status', 'car_id', 'branch_id', 'driver_id',];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

//    public function vehicleCheckRecords(): HasMany
//    {
//        return $this->hasMany(VehicleCheckRecords::class);
//    }
}
