<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReceiveCar extends Model
{
    use HasFactory;

    protected $fillable=[];

//    public function vehicleCheckRecords(): HasMany
//    {
//        return $this->hasMany(VehicleCheckRecords::class);
//    }
}
