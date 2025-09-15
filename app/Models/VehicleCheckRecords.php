<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleCheckRecords extends Model
{
    use HasFactory;

    const minor_scratch = 1;
    const deep_scratch = 2;
    const very_deep_scratch = 3;
    const bend_structure = 4;


    protected $fillable = ['fuel_type', 'meter_reading', 'oil_type', 'reflective_triangle_availability',
                            'fire_extinguisher_availability', 'interior_screen_status', 'interior_upholstery_status',
                            'tire_status', 'first_aid_kit_status', 'amount_of_fuel_available', 'recall_date',
                            'oil_change_date', 'air_status', 'radio_recorder_status', 'speedometer_status', 'cover_equipment',
                            'spare_wheel_status', 'key_status', 'note_one', 'note_two', 'exit_counter', 'technical_status_id','car_id'];



    public function technicalStatus(): BelongsTo
    {
        return $this->belongsTo(TechnicalStatus::class);
    }

    // In VehicleCheckRecord.php (Model)
    public function vehicleCheckRecordImages(): HasMany
    {
        return $this->hasMany(VehicleCheckRecordImage::class,'vehicle_check_record_id');
    }


    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }


}
