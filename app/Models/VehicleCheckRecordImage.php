<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleCheckRecordImage extends Model
{
    use HasFactory;

    protected $fillable = ['path', 'vehicle_check_record_id', 'vehicle_rent_id', 'company_rent_id',];

    public function vehicleCheckRecord(): BelongsTo
    {
        return $this->belongsTo(VehicleCheckRecords::class,'vehicle_check_record_id');
    }
}
